<?php
namespace App\Models;

use App\Core\Model;

class ClientModel extends Model
{
    /** Récupère l'id client depuis user_id (le rôle "client" est provisionné à l'inscription) */
    public function getClientIdByUserId(int $userId): int|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT id FROM clients WHERE user_id = :uid'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchColumn();
    }

    /** Profil client complet (infos utilisateur + préférences) */
    public function getById(int $clientId): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT c.*, u.name, u.firstname, u.email, u.localisation
             FROM clients c
             JOIN users u ON u.id = c.user_id
             WHERE c.id = :id'
        );
        $stmt->execute(['id' => $clientId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
