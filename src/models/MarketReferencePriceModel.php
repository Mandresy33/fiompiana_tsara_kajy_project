<?php
namespace App\Models;

use App\Core\Model;

/**
 * Prix de référence marché utilisés par le module Simulation (UC-04).
 * Remplace les anciennes constantes statiques Enums::DEFAULT_FOOD_PRICE_PER_KG,
 * DEFAULT_ACQUISITION_COST, DEFAULT_SALE_PRICE_PER_KG : les valeurs sont
 * désormais pilotées en base (table market_reference_prices), avec une ligne
 * par type d'élevage et une ligne globale de repli (livestock_type_id IS NULL).
 * Gérable depuis le dashboard Admin.
 */
class MarketReferencePriceModel extends Model
{
    /** Valeurs de repli codées en dur, utilisées uniquement si la table est vide (sécurité). */
    private const HARD_FALLBACK = [
        'food_price_per_kg' => 800,
        'acquisition_cost'  => 5000,
        'sale_price_per_kg' => 12000,
    ];

    /**
     * Récupère les prix de référence pour un type d'élevage donné.
     * Si aucune ligne dédiée n'existe, retombe sur la ligne globale
     * (livestock_type_id IS NULL), puis sur les valeurs codées en dur.
     */
    public function getForLivestockType(?int $livestockTypeId): array
    {
        if ($livestockTypeId) {
            $stmt = $this->db->getPdo()->prepare('
                SELECT food_price_per_kg, acquisition_cost, sale_price_per_kg
                FROM market_reference_prices
                WHERE livestock_type_id = :type_id
            ');
            $stmt->execute(['type_id' => $livestockTypeId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                return $row;
            }
        }

        $stmt = $this->db->getPdo()->query('
            SELECT food_price_per_kg, acquisition_cost, sale_price_per_kg
            FROM market_reference_prices
            WHERE livestock_type_id IS NULL
            LIMIT 1
        ');
        $default = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $default ?: self::HARD_FALLBACK;
    }

    /** Liste tous les prix de référence (pour l'écran Admin) avec le libellé du type d'élevage. */
    public function getAll(): array
    {
        $stmt = $this->db->getPdo()->query('
            SELECT mrp.*, lt.wording AS livestock_type_name
            FROM market_reference_prices mrp
            LEFT JOIN livestocktypes lt ON lt.id = mrp.livestock_type_id
            ORDER BY (mrp.livestock_type_id IS NULL) DESC, lt.wording ASC
        ');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare('SELECT * FROM market_reference_prices WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Met à jour un jeu de prix existant (action Admin). */
    public function update(int $id, float $foodPrice, float $acquisitionCost, float $salePrice, int $adminUserId): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE market_reference_prices
            SET food_price_per_kg = :food_price,
                acquisition_cost  = :acquisition_cost,
                sale_price_per_kg = :sale_price,
                updated_at        = CURRENT_TIMESTAMP,
                updated_by        = :admin_id
            WHERE id = :id
        ');
        return $stmt->execute([
            'id'                => $id,
            'food_price'        => $foodPrice,
            'acquisition_cost'  => $acquisitionCost,
            'sale_price'        => $salePrice,
            'admin_id'          => $adminUserId,
        ]);
    }
}
