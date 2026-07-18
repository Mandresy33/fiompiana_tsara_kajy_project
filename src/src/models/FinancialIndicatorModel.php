<?php
namespace App\Models;

use App\Core\Model;

class FinancialIndicatorModel extends Model
{
    /** Historique des indicateurs financiers d'un projet (courbe du dashboard P-09) */
    public function getByProject(int $projectId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT * FROM financialindicators
            WHERE project_id = :project_id
            ORDER BY calcul_date ASC, id ASC
        ');
        $stmt->execute(['project_id' => $projectId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getLatestByProject(int $projectId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT * FROM financialindicators
            WHERE project_id = :project_id
            ORDER BY calcul_date DESC, id DESC
            LIMIT 1
        ');
        $stmt->execute(['project_id' => $projectId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Insère un nouveau point de mesure (appelé après activation et après chaque suivi journalier) */
    public function create(
        int $projectId,
        float $realTotalCost,
        float $costPerAnimal,
        float $salePriceRec,
        float $estimatedProfit,
        int $numAnimalAlive
    ): int {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO financialindicators
                (project_id, real_total_cost, "costPerAnimal", "salePriceRec",
                 "estimatedProfit", num_animal_alive, calcul_date)
            VALUES
                (:project_id, :real_total_cost, :cost_per_animal, :sale_price_rec,
                 :estimated_profit, :num_animal_alive, CURRENT_DATE)
            RETURNING id
        ');
        $stmt->execute([
            'project_id'       => $projectId,
            'real_total_cost'  => $realTotalCost,
            'cost_per_animal'  => $costPerAnimal,
            'sale_price_rec'   => $salePriceRec,
            'estimated_profit' => $estimatedProfit,
            'num_animal_alive' => $numAnimalAlive,
        ]);
        return (int)$stmt->fetchColumn();
    }
}
