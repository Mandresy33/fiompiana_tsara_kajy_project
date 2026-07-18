<?php
namespace App\Models;

use App\Core\Model;

/**
 * Demandes d'achat publiées par les clients (E-vidy — FTK12/13).
 *
 * Remarque de conception : la table `demands` ne porte pas de colonne
 * "farmer_id" (aucune table de liaison demande <-> éleveur n'existe dans le
 * schéma fourni). Le champ `isAvailable` sert donc de statut simple :
 * true = demande ouverte, visible par les éleveurs ; false = prise en
 * charge / retirée. L'éleveur intéressé contacte le client via les
 * coordonnées affichées (localisation, téléphone) puis marque la demande
 * comme prise en charge.
 */
class DemandModel extends Model
{
    private const SELECT_BASE = "
        SELECT d.*,
               fp.name AS product_name,
               fp.url_image,
               fpc.id   AS category_id,
               fpc.name AS category_name
        FROM demands d
        JOIN farmerproducts fp          ON fp.id = d.product_id
        JOIN farmerproductcategories fpc ON fpc.id = fp.category_id
    ";

    /** Même base, avec en plus les coordonnées du client — utilisée côté éleveur */
    private const SELECT_WITH_CLIENT = "
        SELECT d.*,
               fp.name AS product_name,
               fp.url_image,
               fpc.id   AS category_id,
               fpc.name AS category_name,
               u.name, u.firstname, u.localisation
        FROM demands d
        JOIN farmerproducts fp          ON fp.id = d.product_id
        JOIN farmerproductcategories fpc ON fpc.id = fp.category_id
        JOIN clients c ON c.id = d.client_id
        JOIN users   u ON u.id = c.user_id
    ";

    /** Crée une nouvelle demande (FTK12) */
    public function create(int $clientId, int $productId, float $quantity, float $unitPrice): int
    {
        $pdo = $this->db->getPdo();
        $stmt = $pdo->prepare('
            INSERT INTO demands (product_id, client_id, quantity, unit_price, "isAvailable")
            VALUES (:product_id, :client_id, :quantity, :unit_price, true)
        ');
        $stmt->execute([
            'product_id' => $productId,
            'client_id'  => $clientId,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
        ]);
        return (int)$pdo->lastInsertId();
    }

    /** Liste des demandes d'un client donné (les plus récentes en premier) */
    public function getByClient(int $clientId): array
    {
        $stmt = $this->db->getPdo()->prepare(
            self::SELECT_BASE . ' WHERE d.client_id = :client_id ORDER BY d.id DESC'
        );
        $stmt->execute(['client_id' => $clientId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->getPdo()->prepare(self::SELECT_BASE . ' WHERE d.id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** Vérifie que la demande appartient bien au client connecté avant modif/suppression */
    public function belongsToClient(int $demandId, int $clientId): bool
    {
        $stmt = $this->db->getPdo()->prepare(
            'SELECT COUNT(*) FROM demands WHERE id = :id AND client_id = :client_id'
        );
        $stmt->execute(['id' => $demandId, 'client_id' => $clientId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Modifie la quantité / le prix proposé d'une demande existante (FTK13) */
    public function update(int $id, int $productId, float $quantity, float $unitPrice): bool
    {
        $stmt = $this->db->getPdo()->prepare('
            UPDATE demands
            SET product_id = :product_id, quantity = :quantity, unit_price = :unit_price
            WHERE id = :id
        ');
        return $stmt->execute([
            'id'         => $id,
            'product_id' => $productId,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }

    /** Retire une demande (FTK13) */
    public function delete(int $id): bool
    {
        $stmt = $this->db->getPdo()->prepare('DELETE FROM demands WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Demandes encore ouvertes, visibles côté éleveur (FTK11 marketplace inversée).
     * Filtrable par catégorie de produit.
     */
    public function getAvailable(?int $categoryId = null): array
    {
        $sql = self::SELECT_WITH_CLIENT . '
            WHERE d."isAvailable" = true';
        $params = [];
        if ($categoryId) {
            $sql .= ' AND fpc.id = :category_id';
            $params['category_id'] = $categoryId;
        }
        $sql .= ' ORDER BY d.id DESC';

        $stmt = $this->db->getPdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Demandes ouvertes correspondant aux spécialités déclarées par l'éleveur
     * (FTK17 — recommandation simple par correspondance de texte, le schéma
     * ne prévoyant pas de table de liaison spécialité <-> catégorie).
     */
    public function getMatchingForFarmer(int $farmerId): array
    {
        $sql = self::SELECT_WITH_CLIENT . '
            WHERE d."isAvailable" = true
              AND EXISTS (
                  SELECT 1 FROM farmerspecialities fs
                  WHERE fs.id_farmer = :farmer_id
                    AND (LOWER(fp.name) LIKE LOWER(CONCAT(\'%\', fs.speciality, \'%\'))
                         OR LOWER(fpc.name) LIKE LOWER(CONCAT(\'%\', fs.speciality, \'%\')))
              )
            ORDER BY d.id DESC';

        $stmt = $this->db->getPdo()->prepare($sql);
        $stmt->execute(['farmer_id' => $farmerId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** Coordonnées du client à l'origine d'une demande (pour que l'éleveur le contacte) */
    public function getClientContact(int $demandId): array|false
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT u.name, u.firstname, u.localisation, u.email,
                   (SELECT p.phone FROM phones p WHERE p.user_id = u.id LIMIT 1) AS phone
            FROM demands d
            JOIN clients c ON c.id = d.client_id
            JOIN users   u ON u.id = c.user_id
            WHERE d.id = :id
        ');
        $stmt->execute(['id' => $demandId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /** L'éleveur marque la demande comme prise en charge (FTK13) */
    public function markFulfilled(int $id): bool
    {
        $stmt = $this->db->getPdo()->prepare(
            'UPDATE demands SET "isAvailable" = false WHERE id = :id'
        );
        return $stmt->execute(['id' => $id]);
    }

    /** Compte les demandes ouvertes / clôturées d'un client (pour un petit résumé sur le tableau de bord) */
    public function countByStatus(int $clientId): array
    {
        $stmt = $this->db->getPdo()->prepare('
            SELECT "isAvailable", COUNT(*) AS total
            FROM demands
            WHERE client_id = :client_id
            GROUP BY "isAvailable"
        ');
        $stmt->execute(['client_id' => $clientId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $counts = ['open' => 0, 'closed' => 0];
        foreach ($rows as $row) {
            $counts[$row['isAvailable'] ? 'open' : 'closed'] = (int)$row['total'];
        }
        return $counts;
    }
}
