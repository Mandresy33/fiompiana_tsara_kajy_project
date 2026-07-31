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
            ORDER BY t.id DESC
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

    /** Crée une nouvelle formation / guide */
    public function create(int $livestockTypeId, string $title, string $content, ?string $category = null): int
    {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO trainings ("liveStockType_id", title, content, category)
            VALUES (:type_id, :title, :content, :category)
        ');
        $stmt->execute([
            'type_id'  => $livestockTypeId,
            'title'    => $title,
            'content'  => $content,
            'category' => $category ?: null,
        ]);
        return (int)$this->db->getPdo()->lastInsertId();
    }

    /** Modifie une formation / guide existante */
    public function update(int $id, int $livestockTypeId, string $title, string $content, ?string $category = null): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE trainings
            SET "liveStockType_id" = :type_id, title = :title, content = :content, category = :category
            WHERE id = :id
        ');
        return $stmt->execute([
            'id'       => $id,
            'type_id'  => $livestockTypeId,
            'title'    => $title,
            'content'  => $content,
            'category' => $category ?: null,
        ]);
    }

    /** Supprime une formation / guide */
    public function delete(int $id): bool
    {
        $stmt = $this->db->getPdo()->prepare('DELETE FROM trainings WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
