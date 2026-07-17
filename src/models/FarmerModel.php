<?php
namespace App\Models;

use App\Core\Model;

class FarmerModel extends Model
{
    /** Récupère l'id farmer depuis user_id */
    public function getFarmerIdByUserId(int $userId): int|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT id FROM farmers WHERE user_id = :uid'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchColumn();
    }

    public function getById(int $farmerId): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT f.*, u.name, u.firstname, u.email
             FROM farmers f
             JOIN users u ON u.id = f.user_id
             WHERE f.id = :id'
        );
        $stmt->execute(['id' => $farmerId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
