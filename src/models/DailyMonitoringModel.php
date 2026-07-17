<?php
namespace App\Models;

use App\Core\Model;

class DailyMonitoringModel extends Model
{
    /** Historique de suivi d'un projet, du plus récent au plus ancien */
    public function getByProject(int $projectId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT * FROM dailymonitorings
            WHERE project_id = :project_id
            ORDER BY "monitoringDate" DESC, id DESC
        ');
        $stmt->execute(['project_id' => $projectId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function create(
        int $projectId,
        string $monitoringDate,
        int $mortalityNumber,
        float $foodQuantity,
        float $additionalExpense,
        ?string $remark
    ): int {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO dailymonitorings
                (project_id, "monitoringDate", mortality_number, food_quantity, "additionalExpense", remark)
            VALUES
                (:project_id, :monitoring_date, :mortality_number, :food_quantity, :additional_expense, :remark)
            RETURNING id
        ');
        $stmt->execute([
            'project_id'         => $projectId,
            'monitoring_date'    => $monitoringDate,
            'mortality_number'   => $mortalityNumber,
            'food_quantity'      => $foodQuantity,
            'additional_expense' => $additionalExpense,
            'remark'             => $remark,
        ]);
        return (int)$stmt->fetchColumn();
    }

    /** Cumuls depuis le début du projet — utilisés pour recalculer les indicateurs financiers */
    public function getCumulativeStats(int $projectId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                COALESCE(SUM(mortality_number), 0)   AS total_mortality,
                COALESCE(SUM(food_quantity), 0)       AS total_food_quantity,
                COALESCE(SUM("additionalExpense"), 0) AS total_additional_expense,
                COUNT(*)                              AS nb_entries
            FROM dailymonitorings
            WHERE project_id = :project_id
        ');
        $stmt->execute(['project_id' => $projectId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
