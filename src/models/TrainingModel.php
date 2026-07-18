<?php
namespace App\Models;

use App\Core\Model;

class TrainingModel extends Model
{
    /** Toutes les fiches, avec le nom du type d'élevage associé */
    public function getAll(): array
    {
        $stmt = $this->db->getPdo()->query('
            SELECT t.*, lt.wording AS livestock_type_name
            FROM trainings t
            JOIN livestocktypes lt ON lt.id = t."liveStockType_id"
            ORDER BY t.title ASC
        ');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT t.*, lt.wording AS livestock_type_name
            FROM trainings t
            JOIN livestocktypes lt ON lt.id = t."liveStockType_id"
            WHERE t.id = :id
        ');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Filtre par type d'élevage (menu déroulant sur la page guide) */
    public function getByType(int $livestockTypeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT t.*, lt.wording AS livestock_type_name
            FROM trainings t
            JOIN livestocktypes lt ON lt.id = t."liveStockType_id"
            WHERE t."liveStockType_id" = :type_id
            ORDER BY t.title ASC
        ');
        $stmt->execute(['type_id' => $livestockTypeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
