<?php
namespace App\Models;

use App\Core\Model;

/**
 * Catalogue générique des produits d'élevage (ex. "Poulet", "Œufs", "Zébu"),
 * utilisé par les clients pour publier une demande d'achat (FTK12) et par les
 * éleveurs pour retrouver les demandes correspondant à leurs spécialités (FTK17).
 */
class FarmerProductModel extends Model
{
    public function getAllCategories(): array
    {
        $stmt = $this->db->getPdo()->query(
            'SELECT id, name FROM farmerproductcategories ORDER BY name ASC'
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getAllProducts(): array
    {
        $stmt = $this->db->getPdo()->query(
            'SELECT * FROM farmer_products_view ORDER BY category_name ASC, name ASC'
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT * FROM farmer_products_view WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
