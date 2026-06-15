<?php
namespace App\Models;
use App\Core\Model;

class OrderModel extends Model
{
    /** Toutes les commandes d'un store */
    public function getByStore(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                o.*,
                u.name        AS client_name,
                u.firstname   AS client_firstname,
                u.email       AS client_email,
                COUNT(cl.id)  AS nb_lines,
                COALESCE(SUM(cl.total), 0) AS computed_total
            FROM orders o
            JOIN users u       ON u.id = o.user_id
            JOIN commandlines cl ON cl.order_id = o.id
            WHERE o.store_id = :store_id
            GROUP BY o.id, u.name, u.firstname, u.email
            ORDER BY o.order_date DESC
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Lignes de commande d'une commande */
    public function getLines(int $orderId): array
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

    /** Une seule commande */
    public function getOne(int $orderId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT o.*, u.name AS client_name, u.firstname AS client_firstname, u.email AS client_email
            FROM orders o
            JOIN users u ON u.id = o.user_id
            WHERE o.id = :id
        ');
        $stmt->execute(['id' => $orderId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Marquer une commande comme payée */
    public function markPaid(int $orderId): bool
    {
        $stmt = $this->db->getPdo()->prepare(
            'UPDATE orders SET paid = true WHERE id = :id'
        );
        return $stmt->execute(['id' => $orderId]);
    }

    /** Statistiques de vente pour le dashboard */
    public function getSalesStats(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                COUNT(DISTINCT o.id)                                        AS total_orders,
                COUNT(DISTINCT o.user_id)                                   AS total_clients,
                COALESCE(SUM(o.total_amount), 0)                            AS total_revenue,
                COALESCE(AVG(o.total_amount), 0)                            AS avg_order,
                COUNT(DISTINCT CASE WHEN o.paid = true  THEN o.id END)      AS paid_orders,
                COUNT(DISTINCT CASE WHEN o.paid = false OR o.paid IS NULL THEN o.id END) AS unpaid_orders
            FROM orders o
            WHERE o.store_id = :store_id
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Revenus des 6 derniers mois (pour graphique) */
    public function getMonthlyRevenue(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare("
            SELECT
                TO_CHAR(o.order_date, 'YYYY-MM') AS month,
                COALESCE(SUM(o.total_amount), 0) AS revenue,
                COUNT(o.id)                      AS nb_orders
            FROM orders o
            WHERE o.store_id = :store_id
              AND o.order_date >= NOW() - INTERVAL '6 months'
            GROUP BY TO_CHAR(o.order_date, 'YYYY-MM')
            ORDER BY month ASC
        ");
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Top produits vendus */
    public function getTopProducts(int $storeId, int $limit = 5): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                p.name,
                SUM(cl.quantity)            AS total_qty,
                SUM(cl.total)               AS total_revenue
            FROM commandlines cl
            JOIN orders o   ON o.id  = cl.order_id
            JOIN products p ON p.id  = cl.product_id
            WHERE o.store_id = :store_id
            GROUP BY p.name
            ORDER BY total_qty DESC
            LIMIT :lim
        ');
        $stmt->bindValue('store_id', $storeId, \PDO::PARAM_INT);
        $stmt->bindValue('lim',      $limit,   \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Clients distincts du store */
    public function getClients(int $storeId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT
                u.id,
                u.name,
                u.firstname,
                u.email,
                COUNT(DISTINCT o.id)         AS nb_orders,
                COALESCE(SUM(o.total_amount), 0) AS total_spent,
                MAX(o.order_date)            AS last_order
            FROM orders o
            JOIN users u ON u.id = o.user_id
            WHERE o.store_id = :store_id
            GROUP BY u.id, u.name, u.firstname, u.email
            ORDER BY total_spent DESC
        ');
        $stmt->execute(['store_id' => $storeId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}