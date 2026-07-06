<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\MarketPlaceModel;

class MarketplaceController extends Controller
{
    private MarketPlaceModel $marketplace;

    public function __construct()
    {
        $this->marketplace = new MarketPlaceModel();
    }

    /**
     * Redirection vers une route donnée
     */
    private function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    /**
     * Retourne une réponse JSON
     */
    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    /**
     * Liste des magasins
     */
    public function index(): void
    {
        $stores = $this->marketplace->getAllStores();
        $this->render('marketplace/marketplace', [
            'stores' => $stores
        ], 'marketplace');
    }

    /**
     * Recherche de magasins
     */
    public function search(): void
    {
        $q = $_GET['q'] ?? '';
        $stores = $this->marketplace->searchStores($q);

        $this->render('marketplace/marketplace', [
            'stores' => $stores,
            'query'  => $q
        ], 'marketplace');
    }

    /**
     * Détail d'un magasin + produits
     */
    public function show(int $storeId): void
    {
        $store = $this->marketplace->getStoreById($storeId);

        if (!$store) {
            $this->redirect('/marketplace');
            return;
        }

        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;

        $products   = $this->marketplace->getStoreProducts($storeId, $categoryId);
        $categories = $this->marketplace->getStoreCategories($storeId);

        $this->render('marketplace/show', [
            'store'      => $store,
            'products'   => $products,
            'categories' => $categories,
            'selectedCategory' => $categoryId
        ], 'marketplace');
    }

    /**
     * Récupération d’un produit dans un magasin (AJAX ou page détail)
     */
    public function product(int $storeId, int $productId): void
    {
        $product = $this->marketplace->getProduct($storeId, $productId);

        if (!$product) {
            $this->json(['error' => 'Produit introuvable'], 404);
            return;
        }

        $this->json($product);
    }

    /**
     * Création d'une commande
     */
    public function createOrder(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->json(['error' => 'Non authentifié'], 401);
            return;
        }

        $userId  = (int) $_SESSION['user_id'];
        // Supporter POST form-data et JSON payload
        $storeId = 0;
        $items = [];

        if (!empty($_POST)) {
            $storeId = (int) ($_POST['store_id'] ?? 0);
            $items   = $_POST['items'] ?? [];
        } else {
            $raw = file_get_contents('php://input');
            if ($raw) {
                $data = json_decode($raw, true);
                if (is_array($data)) {
                    $storeId = (int) ($data['store_id'] ?? 0);
                    $items = $data['items'] ?? [];
                }
            }
        }

        if (empty($storeId) || empty($items)) {
            $this->json(['error' => 'Données invalides'], 400);
            return;
        }

        $orderId = $this->marketplace->createOrder($userId, $storeId, $items);

        if (!$orderId) {
            $this->json(['error' => 'Stock insuffisant ou erreur'], 400);
            return;
        }

        $this->json([
            'success'  => true,
            'order_id' => $orderId
        ]);
    }

    /**
     * Historique des commandes client
     */
    public function myOrders(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }

        $userId = (int) $_SESSION['user_id'];
        $orders = $this->marketplace->getClientOrders($userId);

        $this->render('marketplace/orders', [
            'orders' => $orders
        ], 'marketplace');
    }

    /**
     * Détail d'une commande client
     */
    public function orderDetail(int $orderId): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }

        $userId = (int) $_SESSION['user_id'];

        $order = $this->marketplace->getClientOrderDetail($orderId, $userId);

        if (!$order) {
            $this->redirect('/marketplace/orders');
            return;
        }

        $lines = $this->marketplace->getOrderLines($orderId);

        $this->render('marketplace/order_detail', [
            'order' => $order,
            'lines' => $lines
        ], 'marketplace');
    }
}