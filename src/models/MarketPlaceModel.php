<?php
namespace App\Models;

use App\Core\Model;

class MarketPlaceModel extends Model
{
    /**
     * Récupère tous les magasins avec leur nombre de produits
     * et quelques stats (pour la page listing des magasins)
     */
    public function getAllStores(): array
    {
        $stmt = $this->db->getPdo()->query('
            SELECT
                s.id,
                s.name,
                s.description,
                s.localisation,
                u.name        AS supplier_name,
                u.firstname   AS supplier_firstname,
                COUNT(DISTINCT ps.product_id) AS product_count
            FROM stores s
            JOIN suppliers sup ON sup.id = s.supplier_id
            JOIN users u       ON u.id   = sup.user_id
            LEFT JOIN productstore ps ON ps.store_id = s.id AND ps.quantity > 0
            GROUP BY s.id, s.name, s.description, s.localisation, u.name, u.firstname
            ORDER BY s.name ASC
        ');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Recherche de magasins par nom ou localisation
     */
    public function searchStores(string $q): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                s.id,
                s.name,
                s.description,
                s.localisation,
                u.name        AS supplier_name,
                u.firstname   AS supplier_firstname,
                COUNT(DISTINCT ps.product_id) AS product_count
            FROM stores s
            JOIN suppliers sup ON sup.id = s.supplier_id
            JOIN users u       ON u.id   = sup.user_id
            LEFT JOIN productstore ps ON ps.store_id = s.id AND ps.quantity > 0
            WHERE LOWER(s.name) LIKE LOWER(:q)
               OR LOWER(s.localisation) LIKE LOWER(:q)
               OR LOWER(s.description) LIKE LOWER(:q)
            GROUP BY s.id, s.name, s.description, s.localisation, u.name, u.firstname
            ORDER BY s.name ASC
        ');
        $stmt->execute(['q' => '%' . $q . '%']);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un magasin par son id (avec infos du fournisseur)
     */
    public function getStoreById(int $storeId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                s.*,
                u.name      AS supplier_name,
                u.firstname AS supplier_firstname,
                u.email     AS supplier_email
            FROM stores s
            JOIN suppliers sup ON sup.id = s.supplier_id
            JOIN users u       ON u.id   = sup.user_id
            WHERE s.id = :id
        ');
        $stmt->execute(['id' => $storeId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Produits disponibles (stock > 0) d'un magasin, avec filtre catégorie optionnel
     */
    public function getStoreProducts(int $storeId, ?int $categoryId = null): array
    {
        $sql = '
            SELECT
                ps.product_id,
                ps.description,
                ps.unity,
                ps.quantity,
                ps.unit_price,
                p.name        AS product_name,
                p.url_image,
                c.id          AS category_id,
                c.name        AS category_name
            FROM productstore ps
            JOIN products   p ON p.id = ps.product_id
            JOIN categories c ON c.id = p.category_id
            WHERE ps.store_id = :store_id
              AND ps.quantity  > 0
        ';
        $params = ['store_id' => $storeId];

        if ($categoryId !== null) {
            $sql .= ' AND c.id = :cat_id';
            $params['cat_id'] = $categoryId;
        }

        $sql .= ' ORDER BY p.name ASC';
        $stmt = $this->db->getPdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Catégories disponibles dans un magasin (uniquement les catégories avec stock > 0)
     */
    public function getStoreCategories(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT DISTINCT c.id, c.name
            FROM productstore ps
            JOIN products   p ON p.id = ps.product_id
            JOIN categories c ON c.id = p.category_id
            WHERE ps.store_id = :store_id
              AND ps.quantity  > 0
            ORDER BY c.name ASC
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un produit précis dans un magasin (pour le formulaire de commande)
     */
    public function getProduct(int $storeId, int $productId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                ps.*,
                p.name      AS product_name,
                p.url_image,
                c.name      AS category_name
            FROM productstore ps
            JOIN products   p ON p.id = ps.product_id
            JOIN categories c ON c.id = p.category_id
            WHERE ps.store_id  = :store_id
              AND ps.product_id = :product_id
        ');
        $stmt->execute(['store_id' => $storeId, 'product_id' => $productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Crée une commande et ses lignes (transaction)
     * $items = [['product_id'=>, 'quantity'=>, 'unit_price'=>], ...]
     * Retourne l'id de la commande créée ou false
     */
    public function createOrder(int $userId, int $storeId, array $items): int|false
    {
        $pdo = $this->db->getPdo();

        try {
            $pdo->beginTransaction();

            // Calcul du total
            $total = 0;
            foreach ($items as $item) {
                $total += $item['quantity'] * $item['unit_price'];
            }

            // Créer la commande
            $stmt = $pdo->prepare('
                INSERT INTO orders (user_id, store_id, total_amount, order_date, paid)
                VALUES (:user_id, :store_id, :total_amount, NOW(), false)
            ');
            $stmt->execute([
                'user_id'      => $userId,
                'store_id'     => $storeId,
                'total_amount' => $total,
            ]);
            $orderId = (int)$pdo->lastInsertId();

            // Lignes de commande + décrémenter le stock
            $stmtLine = $pdo->prepare('
                INSERT INTO commandlines (order_id, product_id, quantity, unit_price, total)
                VALUES (:order_id, :product_id, :quantity, :unit_price, :total)
            ');
            $stmtStock = $pdo->prepare('
                UPDATE productstore
                SET quantity = quantity - :qty
                WHERE store_id = :store_id AND product_id = :product_id AND quantity >= :qty
            ');

            foreach ($items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];

                $stmtLine->execute([
                    'order_id'   => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total'      => $lineTotal,
                ]);

                // Décrémenter le stock
                $stmtStock->execute([
                    'qty'        => $item['quantity'],
                    'store_id'   => $storeId,
                    'product_id' => $item['product_id'],
                ]);

                if ($stmtStock->rowCount() === 0) {
                    // Stock insuffisant
                    $pdo->rollBack();
                    return false;
                }
            }

            (new StoreClientModel())->ensureStoreClientForUser($storeId, $userId);
            $pdo->commit();
            return $orderId;

        } catch (\Exception $e) {
            $pdo->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }

    /**
     * Historique des commandes d'un client dans tous les magasins
     */
    public function getClientOrders(int $userId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                o.*,
                s.name AS store_name,
                COUNT(cl.id)         AS nb_lines,
                COALESCE(SUM(cl.total), 0) AS computed_total
            FROM orders o
            JOIN stores s         ON s.id = o.store_id
            JOIN commandlines cl  ON cl.order_id = o.id
            WHERE o.user_id = :user_id
            GROUP BY o.id, s.name
            ORDER BY o.order_date DESC
        ');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Détail d'une commande client (avec vérification ownership)
     */
    public function getClientOrderDetail(int $orderId, int $userId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                o.*,
                s.name        AS store_name,
                s.localisation AS store_localisation
            FROM orders o
            JOIN stores s ON s.id = o.store_id
            WHERE o.id = :id AND o.user_id = :user_id
        ');
        $stmt->execute(['id' => $orderId, 'user_id' => $userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Lignes d'une commande
     */
    public function getOrderLines(int $orderId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT cl.*, p.name AS product_name, p.url_image
            FROM commandlines cl
            JOIN products p ON p.id = cl.product_id
            WHERE cl.order_id = :order_id
        ');
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}