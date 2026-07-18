<?php
namespace App\Models;

use App\Core\Model;

class StoreModel extends Model
{
    /** Récupère tous les magasins d'un supplier */
    public function getBySupplier(int $supplierId): array
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT * FROM stores WHERE supplier_id = :sid ORDER BY id DESC'
        );
        $stmt->execute(['sid' => $supplierId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Crée un nouveau magasin */
    public function create(int $supplierId, string $name, string $description, string $localisation): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO stores (supplier_id, name, description, localisation)
            VALUES (:supplier_id, :name, :description, :localisation)
        ');
        return $stmt->execute([
            'supplier_id'  => $supplierId,
            'name'         => $name,
            'description'  => $description,
            'localisation' => $localisation,
        ]);
    }

    /** Vérifie que le store appartient bien au supplier */
    public function belongsTo(int $storeId, int $supplierId): bool
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT COUNT(*) FROM stores WHERE id = :id AND supplier_id = :sid'
        );
        $stmt->execute(['id' => $storeId, 'sid' => $supplierId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Supprime un magasin */
    public function delete(int $storeId): bool
    {
        $stmt = $this->db->getPdo()->prepare('DELETE FROM stores WHERE id = :id');
        return $stmt->execute(['id' => $storeId]);
    }

    /** Récupère l'id supplier depuis user_id */
    public function getSupplierIdByUserId(int $userId): int|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT id FROM suppliers WHERE user_id = :uid'
        );
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchColumn();
    }
    public function getById(int $storeId): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT * FROM stores WHERE id = :id'
        );
        $stmt->execute(['id' => $storeId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function update(int $storeId, string $name, string $description, string $localisation): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE stores
            SET name = :name, description = :description, localisation = :localisation
            WHERE id = :id
        ');
        return $stmt->execute([
            'id'           => $storeId,
            'name'         => $name,
            'description'  => $description,
            'localisation' => $localisation,
        ]);
    }
}