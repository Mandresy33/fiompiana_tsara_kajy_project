<?php
namespace App\Models;

use App\Core\Model;

class StoreClientModel extends Model
{
    /**
     * Récupère tous les clients d'un magasin avec le nombre de commandes et le montant total dépensé.
     */
    public function getByStore(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT 
                sc.*,
                COALESCE(COUNT(DISTINCT o.id), 0) AS nb_orders,
                COALESCE(SUM(o.total_amount), 0)  AS total_spent,
                MAX(o.order_date)                  AS last_order
            FROM store_clients sc
            LEFT JOIN orders o
                   ON o.store_id = sc.store_id
                  AND (
                        (sc.user_id IS NOT NULL AND o.user_id = sc.user_id)
                     OR (sc.user_id IS NULL AND sc.email IS NOT NULL
                         AND sc.email <> \'\'
                         AND o.user_id IN (
                             SELECT id FROM users WHERE LOWER(email) = LOWER(sc.email)
                         ))
                      )
            WHERE sc.store_id = :store_id
            GROUP BY sc.id, sc.store_id, sc.name, sc.email,
                     sc.phone, sc.address, sc.notes, sc.user_id, sc.created_at
            ORDER BY total_spent DESC, sc.name ASC
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id, int $storeId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT * FROM store_clients WHERE id = :id AND store_id = :store_id
        ');
        $stmt->execute(['id' => $id, 'store_id' => $storeId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create(
        int $storeId,
        string $name,
        ?string $email = null,
        ?string $phone = null,
        ?string $address = null,
        ?string $notes = null,
        ?int $userId = null
    ): int {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO store_clients (store_id, name, email, phone, address, notes, user_id)
            VALUES (:store_id, :name, :email, :phone, :address, :notes, :user_id)
        ');
        $stmt->execute([
            'store_id' => $storeId,
            'name'     => $name,
            'email'    => $email ?: null,
            'phone'    => $phone ?: null,
            'address'  => $address ?: null,
            'notes'    => $notes ?: null,
            'user_id'  => $userId ?: null,
        ]);
        return (int)$this->db->getPdo()->lastInsertId();
    }

    public function update(
        int $id,
        int $storeId,
        string $name,
        ?string $email = null,
        ?string $phone = null,
        ?string $address = null,
        ?string $notes = null
    ): bool {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE store_clients
            SET name = :name, email = :email, phone = :phone, address = :address, notes = :notes
            WHERE id = :id AND store_id = :store_id
        ');
        return $stmt->execute([
            'id'       => $id,
            'store_id' => $storeId,
            'name'     => $name,
            'email'    => $email ?: null,
            'phone'    => $phone ?: null,
            'address'  => $address ?: null,
            'notes'    => $notes ?: null,
        ]);
    }

    public function delete(int $id, int $storeId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            DELETE FROM store_clients WHERE id = :id AND store_id = :store_id
        ');
        return $stmt->execute(['id' => $id, 'store_id' => $storeId]);
    }

    /**
     * S'assure qu'un utilisateur qui passe commande est enregistré comme client du magasin.
     */
    public function ensureStoreClientForUser(int $storeId, int $userId): void
    {
        $stmtCheck = $this->db->getPdo()->prepare('
            SELECT id FROM store_clients WHERE store_id = :store_id AND user_id = :user_id
        ');
        $stmtCheck->execute(['store_id' => $storeId, 'user_id' => $userId]);
        if ($stmtCheck->fetch()) {
            return;
        }

        // Récupère les infos de l'utilisateur
        $stmtUser = $this->db->getPdo()->prepare('
            SELECT name, firstname, email, (SELECT phone FROM phones WHERE user_id = users.id LIMIT 1) AS phone, localisation
            FROM users WHERE id = :id
        ');
        $stmtUser->execute(['id' => $userId]);
        $u = $stmtUser->fetch(\PDO::FETCH_ASSOC);

        if ($u) {
            $name = trim(($u['firstname'] ?? '') . ' ' . ($u['name'] ?? ''));
            if (!$name) $name = $u['email'];
            $this->create($storeId, $name, $u['email'], $u['phone'] ?? null, $u['localisation'] ?? null, null, $userId);
        }
    }
}
