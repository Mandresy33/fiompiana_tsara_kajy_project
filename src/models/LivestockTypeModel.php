<?php
namespace App\Models;

use App\Core\Model;

class LivestockTypeModel extends Model
{
    /** Tous les types d'élevage disponibles (pour le select du formulaire projet) */
    public function getAll(): array
    {
        $stmt = $this->db->getPdo()->query(
            'SELECT * FROM livestocktypes ORDER BY wording ASC'
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT * FROM livestocktypes WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
