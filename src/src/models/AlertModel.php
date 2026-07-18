<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Enums;

class AlertModel extends Model
{
    /** Toutes les alertes d'un projet, non lues en premier */
    public function getByProject(int $projectId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT * FROM alerts
            WHERE project_id = :project_id
            ORDER BY read ASC, "alertDate" DESC
        ');
        $stmt->execute(['project_id' => $projectId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Toutes les alertes de tous les projets d'un éleveur (Centre d'alertes global, P-11) */
    public function getByFarmer(int $farmerId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT a.*, lp.name AS project_name
            FROM alerts a
            JOIN livestockproject lp ON lp.id = a.project_id
            WHERE lp.farmer_id = :farmer_id
            ORDER BY a.read ASC, a."alertDate" DESC
        ');
        $stmt->execute(['farmer_id' => $farmerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countUnread(int $farmerId): int
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT COUNT(*)
            FROM alerts a
            JOIN livestockproject lp ON lp.id = a.project_id
            WHERE lp.farmer_id = :farmer_id AND a.read = false
        ');
        $stmt->execute(['farmer_id' => $farmerId]);
        return (int)$stmt->fetchColumn();
    }

    public function create(
        int $monitorId,
        int $projectId,
        string $alertType,
        string $level,
        string $message
    ): int {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO alerts (monitor_id, project_id, alert_type, level, message, "alertDate", read)
            VALUES (:monitor_id, :project_id, :alert_type, :level, :message, CURRENT_TIMESTAMP, false)
            RETURNING id
        ');
        $stmt->execute([
            'monitor_id' => $monitorId,
            'project_id' => $projectId,
            'alert_type' => $alertType,
            'level'      => $level,
            'message'    => $message,
        ]);
        return (int)$stmt->fetchColumn();
    }

    public function markRead(int $alertId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE alerts SET read = true, "readDate" = CURRENT_TIMESTAMP WHERE id = :id
        ');
        return $stmt->execute(['id' => $alertId]);
    }

    /**
     * UC-09 — Génère les alertes intelligentes après un suivi journalier.
     * Règles (documentées, ajustables) :
     *  - Mortalité cumulée > taux std du type d'élevage  → alerte "mortality"
     *    (warning si dépassement < 5 pts, critical au-delà)
     *  - Coût réel cumulé > 90% du budget initial         → alerte "budget"
     *    (warning à 90%, critical à 100%+)
     *  - Aucune règle "food" bloquante par défaut : réservé pour un futur
     *    seuil de consommation alimentaire anormale (à affiner avec les
     *    données de marché du module Admin, P-29).
     */
    public function generateForMonitoring(
        int $monitorId,
        int $projectId,
        int $totalMortality,
        int $initialAnimals,
        float $stdMortalityPct,
        float $realTotalCost,
        float $initialBudget
    ): array {
        $created = [];

        if ($initialAnimals > 0) {
            $mortalityPct = ($totalMortality / $initialAnimals) * 100;
            $excess = $mortalityPct - $stdMortalityPct;

            if ($excess > 0) {
                $level = $excess >= 5 ? Enums::LEVEL_CRITICAL : Enums::LEVEL_WARNING;
                $message = sprintf(
                    'Taux de mortalité cumulé de %.1f%% (%d animaux), au-delà du seuil standard de %.1f%% pour ce type d\'élevage.',
                    $mortalityPct, $totalMortality, $stdMortalityPct
                );
                $id = $this->create($monitorId, $projectId, Enums::ALERT_MORTALITY, $level, $message);
                $created[] = $id;
            }
        }

        if ($initialBudget > 0) {
            $budgetPct = ($realTotalCost / $initialBudget) * 100;
            if ($budgetPct >= 90) {
                $level = $budgetPct >= 100 ? Enums::LEVEL_CRITICAL : Enums::LEVEL_WARNING;
                $message = sprintf(
                    'Coût réel cumulé à %.1f%% du budget initial (%s Ar sur %s Ar).',
                    $budgetPct,
                    number_format($realTotalCost, 0, ',', ' '),
                    number_format($initialBudget, 0, ',', ' ')
                );
                $id = $this->create($monitorId, $projectId, Enums::ALERT_BUDGET, $level, $message);
                $created[] = $id;
            }
        }

        return $created;
    }
}
