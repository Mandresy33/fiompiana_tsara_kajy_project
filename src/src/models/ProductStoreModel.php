<?php
namespace App\Models;
use App\Core\Model;

class ProductStoreModel extends Model
{
    /** Liste tous les produits d'un store avec infos produit */
    public function getByStore(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT ps.*, p.name, p.url_image, c.name AS category_name
            FROM productstore ps
            JOIN products p ON p.id = ps.product_id
            JOIN categories c ON c.id = p.category_id
            WHERE ps.store_id = :store_id
            ORDER BY p.name ASC
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Récupère un produit du store */
    public function getOne(int $storeId, int $productId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT ps.*, p.name, p.url_image, p.category_id
            FROM productstore ps
            JOIN products p ON p.id = ps.product_id
            WHERE ps.store_id = :store_id AND ps.product_id = :product_id
        ');
        $stmt->execute(['store_id' => $storeId, 'product_id' => $productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Ajoute un produit au store */
    public function add(int $storeId, int $productId, string $description, int $unity, int $quantity, float $unitPrice): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO productstore (product_id, store_id, description, unity, quantity, unit_price)
            VALUES (:product_id, :store_id, :description, :unity, :quantity, :unit_price)
        ');
        return $stmt->execute([
            'product_id' => $productId,
            'store_id'   => $storeId,
            'description'=> $description,
            'unity'      => $unity,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }

    /** Met à jour un produit du store */
    public function update(int $storeId, int $productId, string $description, int $unity, int $quantity, float $unitPrice): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE productstore
            SET description = :description, unity = :unity,
                quantity = :quantity, unit_price = :unit_price
            WHERE store_id = :store_id AND product_id = :product_id
        ');
        return $stmt->execute([
            'store_id'   => $storeId,
            'product_id' => $productId,
            'description'=> $description,
            'unity'      => $unity,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }

    /** Met à jour uniquement le stock */
    public function updateStock(int $storeId, int $productId, int $quantity): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE productstore SET quantity = :quantity
            WHERE store_id = :store_id AND product_id = :product_id
        ');
        return $stmt->execute([
            'store_id'   => $storeId,
            'product_id' => $productId,
            'quantity'   => $quantity,
        ]);
    }

    /** Supprime un produit du store */
    public function remove(int $storeId, int $productId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            DELETE FROM productstore
            WHERE store_id = :store_id AND product_id = :product_id
        ');
        return $stmt->execute(['store_id' => $storeId, 'product_id' => $productId]);
    }

    /** Stats résumé pour le dashboard */
    public function getStats(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                COUNT(*)                        AS total_products,
                COALESCE(SUM(quantity), 0)      AS total_stock,
                COALESCE(SUM(quantity * unit_price), 0) AS stock_value,
                COUNT(CASE WHEN quantity = 0 THEN 1 END) AS out_of_stock
            FROM productstore
            WHERE store_id = :store_id
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Tous les produits disponibles (catalogue global) */
    public function getAllProducts(): array
    {
        $stmt = $this->db->getPdo()->query('
            SELECT p.id, p.name, c.name AS category_name
            FROM products p
            JOIN categories c ON c.id = p.category_id
            ORDER BY p.name ASC
        ');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Trouve un produit par nom ou le crée s'il n'existe pas */
    public function findOrCreateProduct(string $productName, int $categoryId = 1): int|false
    {
        // Cherche le produit existant
        $stmt = $this->db->getPdo()->prepare('
            SELECT id FROM products WHERE LOWER(name) = LOWER(:name)
        ');
        $stmt->execute(['name' => $productName]);
        $existing = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($existing) {
            return (int)$existing['id'];
        }
        
        // Crée le nouveau produit si n'existe pas
        $stmt = $this->db->getPdo()->prepare('
            INSERT INTO products (name, category_id, url_image)
            VALUES (:name, :category_id, :url_image)
        ');
        $result = $stmt->execute([
            'name' => $productName,
            'category_id' => $categoryId,
            'url_image' => '',
        ]);
        
        if ($result) {
            return (int)$this->db->getPdo()->lastInsertId();
        }
        
        return false;
    }

    /** Récupère la liste des catégories */
    public function getCategories(): array
    {
        $stmt = $this->db->getPdo()->query('
            SELECT id, name FROM categories ORDER BY name ASC
        ');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}