<?php
namespace App\Models;

use App\Core\Model;

class AdminModel extends Model
{
    /**
     * Statistiques globales pour le dashboard admin.
     */
    public function getStats(): array
    {
        $pdo = $this->db->getPdo();

        $totalUsers     = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $totalFarmers   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE account_type = 'farmer'")->fetchColumn();
        $totalClients   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE account_type = 'client'")->fetchColumn();
        $totalSuppliers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE account_type = 'supplier'")->fetchColumn();

        $activeUsers   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
        $inactiveUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status = 'inactive' OR status = 'banned'")->fetchColumn();

        $totalTrainings = (int)$pdo->query("SELECT COUNT(*) FROM trainings")->fetchColumn();
        $totalStores    = (int)$pdo->query("SELECT COUNT(*) FROM stores")->fetchColumn();
        $totalDemands   = (int)$pdo->query("SELECT COUNT(*) FROM demands")->fetchColumn();

        return [
            'total_users'     => $totalUsers,
            'total_farmers'   => $totalFarmers,
            'total_clients'   => $totalClients,
            'total_suppliers' => $totalSuppliers,
            'active_users'    => $activeUsers,
            'inactive_users'  => $inactiveUsers,
            'total_trainings' => $totalTrainings,
            'total_stores'    => $totalStores,
            'total_demands'   => $totalDemands,
        ];
    }

    /**
     * Liste des utilisateurs filtrable par rôle ou recherche.
     */
    public function getAllUsers(?string $role = null, ?string $search = null): array
    {
        $sql = "
            SELECT u.*,
                   (SELECT STRING_AGG(p.phone, ', ') FROM phones p WHERE p.user_id = u.id) AS phones
            FROM users u
            WHERE 1=1
        ";
        $params = [];

        if ($role && in_array($role, ['farmer', 'client', 'supplier', 'admin', 'simple'])) {
            $sql .= " AND u.account_type = :role";
            $params['role'] = $role;
        }

        if ($search) {
            $sql .= " AND (LOWER(u.name) LIKE LOWER(:q) OR LOWER(u.firstname) LIKE LOWER(:q) OR LOWER(u.email) LIKE LOWER(:q))";
            $params['q'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY u.id DESC";

        $stmt = $this->db->getPdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Alterne le statut d'un utilisateur (active / inactive / banned).
     */
    public function toggleUserStatus(int $userId, string $newStatus): bool
    {
        if (!in_array($newStatus, ['active', 'inactive', 'banned'])) {
            return false;
        }
        $stmt = $this->db->getPdo()->prepare("UPDATE users SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $newStatus, 'id' => $userId]);
    }

    /**
     * Supprime un utilisateur et ses données dépendantes en cascade.
     */
    public function deleteUser(int $userId): bool
    {
        $pdo = $this->db->getPdo();
        try {
            $pdo->beginTransaction();

            $pdo->prepare("DELETE FROM phones WHERE user_id = :id")->execute(['id' => $userId]);
            $pdo->prepare("DELETE FROM farmers WHERE user_id = :id")->execute(['id' => $userId]);
            $pdo->prepare("DELETE FROM clients WHERE user_id = :id")->execute(['id' => $userId]);
            $pdo->prepare("DELETE FROM suppliers WHERE user_id = :id")->execute(['id' => $userId]);
            $pdo->prepare("DELETE FROM admins WHERE id_user = :id")->execute(['id' => $userId]);

            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);

            $pdo->commit();
            return true;
        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log('[AdminModel::deleteUser] ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Vérifie si un utilisateur a le rôle admin.
     */
    public function isAdmin(int $userId): bool
    {
        $stmt = $this->db->getPdo()->prepare("
            SELECT COUNT(*) FROM users WHERE id = :id AND account_type = 'admin'
        ");
        $stmt->execute(['id' => $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
