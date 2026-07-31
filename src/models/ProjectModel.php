<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Enums;

class ProjectModel extends Model
{
    /** Tous les projets d'un éleveur (P-04), avec le libellé du type d'élevage */
    public function getByFarmer(int $farmerId, ?string $status = null): array
    {
        $sql = '
            SELECT lp.*, lt.wording AS type_wording
            FROM livestockproject lp
            JOIN livestocktypes lt ON lt.id = lp.types
            WHERE lp.farmer_id = :farmer_id
        ';
        $params = ['farmer_id' => $farmerId];

        if ($status !== null) {
            $sql .= ' AND lp.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY lp.creation_date DESC';

        $stmt = $this->db->getPdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Projets terminés/annulés pour l'historique (P-12) */
    public function getHistory(int $farmerId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT lp.*, lt.wording AS type_wording
            FROM livestockproject lp
            JOIN livestocktypes lt ON lt.id = lp.types
            WHERE lp.farmer_id = :farmer_id
              AND lp.status IN (:finished, :suspended)
            ORDER BY lp.creation_date DESC
        ');
        $stmt->execute([
            'farmer_id' => $farmerId,
            'finished' => Enums::STATUS_FINISHED,
            'suspended' => Enums::STATUS_SUSPENDED,
        ]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT lp.*, lt.wording AS type_wording, lt.day_cycle_duration,
                   lt.ratio_food_cost, lt.target_sales_weight, lt.std_mortality_rate_pct
            FROM livestockproject lp
            JOIN livestocktypes lt ON lt.id = lp.types
            WHERE lp.id = :id
        ');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Vérifie que le projet appartient bien à l'éleveur (sécurité) */
    public function belongsTo(int $projectId, int $farmerId): bool
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT COUNT(*) FROM livestockproject WHERE id = :id AND farmer_id = :fid'
        );
        $stmt->execute(['id' => $projectId, 'fid' => $farmerId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Crée un nouveau projet en statut "Brouillon", rattaché à une simulation déjà calculée */
    public function create(
        int $farmerId,
        string $name,
        float $initialBudget,
        string $objectif,
        int $simulationId,
        int $types,
        ?string $expectedEndDate,
        string $areaLocalisation
    ): int {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO livestockproject
                (farmer_id, name, inital_budget, objectif, status,
                 creation_date, expected_end_date, simulation_id,
                 area_localisation, types)
            VALUES
                (:farmer_id, :name, :budget, :objectif, :status,
                 CURRENT_TIMESTAMP, :expected_end_date, :simulation_id,
                 :area_localisation, :types)
            RETURNING id
        ');
        $stmt->execute([
            'farmer_id'         => $farmerId,
            'name'              => $name,
            'budget'            => $initialBudget,
            'objectif'          => $objectif,
            'status'            => Enums::STATUS_NOT_STARTED,
            'expected_end_date' => $expectedEndDate,
            'simulation_id'     => $simulationId,
            'area_localisation' => $areaLocalisation,
            'types'             => $types,
        ]);
        return (int)$stmt->fetchColumn();
    }

    /** P-07 — Validation / démarrage : Brouillon → Actif */
    public function activate(int $projectId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE livestockproject
            SET status = :status, begin_date = CURRENT_DATE
            WHERE id = :id AND status = :draft
        ');
        return $stmt->execute([
            'status' => Enums::STATUS_IN_PROGRESS,
            'id'     => $projectId,
            'draft'  => Enums::STATUS_NOT_STARTED,
        ]);
    }

    /** P-08 — Annulation (archivage en lecture seule) */
    public function cancel(int $projectId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE livestockproject
            SET status = :status
            WHERE id = :id
        ');
        return $stmt->execute([
            'status' => Enums::STATUS_SUSPENDED,
            'id'     => $projectId,
        ]);
    }

    /** Clôture un projet actif (utilisé quand la date de vente optimale est atteinte) */
    public function complete(int $projectId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE livestockproject SET status = :status WHERE id = :id
        ');
        return $stmt->execute([
            'status' => Enums::STATUS_FINISHED,
            'id'     => $projectId,
        ]);
    }

    /** Reprise d'un projet suspendu → Actif (la date de début n'est pas modifiée) */
    public function resume(int $projectId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE livestockproject
            SET status = :status
            WHERE id = :id AND status = :suspended
        ');
        return $stmt->execute([
            'status'    => Enums::STATUS_IN_PROGRESS,
            'id'        => $projectId,
            'suspended' => Enums::STATUS_SUSPENDED,
        ]);
    }

    /** Compte des projets par statut (petites cartes KPI sur P-04) */
    public function countByStatus(int $farmerId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT status, COUNT(*) AS nb
            FROM livestockproject
            WHERE farmer_id = :farmer_id
            GROUP BY status
        ');
        $stmt->execute(['farmer_id' => $farmerId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);
        return [
            Enums::STATUS_NOT_STARTED     => (int)($rows[Enums::STATUS_NOT_STARTED]     ?? 0),
            Enums::STATUS_IN_PROGRESS    => (int)($rows[Enums::STATUS_IN_PROGRESS]    ?? 0),
            Enums::STATUS_FINISHED => (int)($rows[Enums::STATUS_FINISHED] ?? 0),
            Enums::STATUS_SUSPENDED => (int)($rows[Enums::STATUS_SUSPENDED] ?? 0),
        ];
    }
}
