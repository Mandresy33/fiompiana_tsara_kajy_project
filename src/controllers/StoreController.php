<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\StoreModel;
use App\Models\ProductStoreModel;
use App\Models\OrderModel;
use App\Models\NotificationModel;

class StoreController extends Controller
{
    // ─────────────────────────────────────
    // GARDE — vérifie session + ownership
    // ─────────────────────────────────────
    private function requireStore(string $id): array
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['user_account_type'] ?? '') !== 'supplier') {
            header('Location: /login'); exit;
        }
        $storeModel = new StoreModel();
        $supplierId = $storeModel->getSupplierIdByUserId((int)$_SESSION['user_id']);
        if (!$supplierId || !$storeModel->belongsTo((int)$id, $supplierId)) {
            http_response_code(403); echo "Accès refusé."; exit;
        }
        $store = $storeModel->getById((int)$id);
        if (!$store) { http_response_code(404); echo "Magasin introuvable."; exit; }
        return $store;
    }

    private function base(array $store, string $active): array
    {
        return [
            'store'     => $store,
            'active'    => $active,
            'user_name' => $_SESSION['user_name'] ?? '',
        ];
    }

    // ─────────────────────────────────────
    // DASHBOARD
    // ─────────────────────────────────────
    public function dashboard(string $id): void
    {
        $store      = $this->requireStore($id);
        $psModel    = new ProductStoreModel();
        $orderModel = new OrderModel();

        $stockStats  = $psModel->getStats((int)$id);
        $salesStats  = $orderModel->getSalesStats((int)$id);
        $monthly     = $orderModel->getMonthlyRevenue((int)$id);
        $topProducts = $orderModel->getTopProducts((int)$id, 5);
        $recentOrders= $orderModel->getByStore((int)$id);
        $recentOrders= array_slice($recentOrders, 0, 5);

        $this->render('store/dashboard', array_merge($this->base($store, 'dashboard'), [
            'title'        => $store['name'] . ' — Dashboard',
            'stockStats'   => $stockStats,
            'salesStats'   => $salesStats,
            'monthly'      => $monthly,
            'topProducts'  => $topProducts,
            'recentOrders' => $recentOrders,
        ]), 'store');
    }

    // ─────────────────────────────────────
    // PRODUITS
    // ─────────────────────────────────────
    public function products(string $id): void
    {
        $store    = $this->requireStore($id);
        $psModel  = new ProductStoreModel();

        $this->render('store/products', array_merge($this->base($store, 'products'), [
            'title'    => 'Produits — ' . $store['name'],
            'products' => $psModel->getByStore((int)$id),
        ]), 'store');
    }

    public function newProduct(string $id): void
    {
        $store   = $this->requireStore($id);
        $psModel = new ProductStoreModel();
        $this->render('store/product_form', array_merge($this->base($store, 'products'), [
            'title'      => 'Ajouter un produit',
            'catalog'    => $psModel->getAllProducts(),
            'categories' => $psModel->getCategories(),
            'product'    => null,
            'error'      => null,
        ]), 'store');
    }

    public function createProduct(string $id): void
    {
        $store      = $this->requireStore($id);
        $productId  = (int)($_POST['product_id'] ?? 0);
        $productName= trim($_POST['product_name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 1);
        $description= trim($_POST['description'] ?? '');
        $unity      = (int)($_POST['unity']       ?? 1);
        $quantity   = (int)($_POST['quantity']    ?? 0);
        $unitPrice  = (float)($_POST['unit_price']?? 0);

        $psModel = new ProductStoreModel();

        // Valide les données
        if ($unitPrice <= 0) {
            $this->render('store/product_form', array_merge($this->base($store, 'products'), [
                'title'      => 'Ajouter un produit',
                'catalog'    => $psModel->getAllProducts(),
                'categories' => $psModel->getCategories(),
                'product'    => null,
                'error'      => 'Le prix unitaire est obligatoire et doit être positif.',
            ]), 'store');
            return;
        }

        // Si product_id vide, crée le produit
        if (!$productId) {
            if (!$productName) {
                $this->render('store/product_form', array_merge($this->base($store, 'products'), [
                    'title'      => 'Ajouter un produit',
                    'catalog'    => $psModel->getAllProducts(),
                    'categories' => $psModel->getCategories(),
                    'product'    => null,
                    'error'      => 'Sélectionnez un produit ou entrez un nom de produit.',
                ]), 'store');
                return;
            }
            $productId = $psModel->findOrCreateProduct($productName, $categoryId);
            if (!$productId) {
                $this->render('store/product_form', array_merge($this->base($store, 'products'), [
                    'title'      => 'Ajouter un produit',
                    'catalog'    => $psModel->getAllProducts(),
                    'categories' => $psModel->getCategories(),
                    'product'    => null,
                    'error'      => 'Erreur lors de la création du produit.',
                ]), 'store');
                return;
            }
        }

        $psModel->add((int)$id, $productId, $description, $unity, $quantity, $unitPrice);
        header('Location: /store/' . $id . '/products'); exit;
    }

    public function editProduct(string $id, string $pid): void
    {
        $store   = $this->requireStore($id);
        $psModel = new ProductStoreModel();
        $product = $psModel->getOne((int)$id, (int)$pid);

        $this->render('store/product_form', array_merge($this->base($store, 'products'), [
            'title'   => 'Modifier le produit',
            'catalog' => $psModel->getAllProducts(),
            'product' => $product,
            'error'   => null,
        ]), 'store');
    }

    public function updateProduct(string $id, string $pid): void
    {
        $this->requireStore($id);
        (new ProductStoreModel())->update(
            (int)$id, (int)$pid,
            trim($_POST['description'] ?? ''),
            (int)($_POST['unity']      ?? 1),
            (int)($_POST['quantity']   ?? 0),
            (float)($_POST['unit_price'] ?? 0)
        );
        header('Location: /store/' . $id . '/products'); exit;
    }

    public function deleteProduct(string $id, string $pid): void
    {
        $this->requireStore($id);
        (new ProductStoreModel())->remove((int)$id, (int)$pid);
        header('Location: /store/' . $id . '/products'); exit;
    }

    // ─────────────────────────────────────
    // STOCKS
    // ─────────────────────────────────────
    public function stocks(string $id): void
    {
        $store    = $this->requireStore($id);
        $products = (new ProductStoreModel())->getByStore((int)$id);

        $this->render('store/stocks', array_merge($this->base($store, 'stocks'), [
            'title'    => 'Stocks — ' . $store['name'],
            'products' => $products,
        ]), 'store');
    }

    public function updateStock(string $id, string $pid): void
    {
        $this->requireStore($id);
        (new ProductStoreModel())->updateStock(
            (int)$id, (int)$pid,
            (int)($_POST['quantity'] ?? 0)
        );
        header('Location: /store/' . $id . '/stocks'); exit;
    }

    // ─────────────────────────────────────
    // COMMANDES
    // ─────────────────────────────────────
    public function orders(string $id): void
    {
        $store  = $this->requireStore($id);
        $orders = (new OrderModel())->getByStore((int)$id);

        $this->render('store/orders', array_merge($this->base($store, 'orders'), [
            'title'  => 'Commandes — ' . $store['name'],
            'orders' => $orders,
        ]), 'store');
    }

    public function orderDetail(string $id, string $oid): void
    {
        $store      = $this->requireStore($id);
        $orderModel = new OrderModel();
        $order      = $orderModel->getOne((int)$oid);
        $lines      = $orderModel->getLines((int)$oid);

        $this->render('store/order_detail', array_merge($this->base($store, 'orders'), [
            'title' => 'Commande #' . $oid,
            'order' => $order,
            'lines' => $lines,
        ]), 'store');
    }

    public function markPaid(string $id, string $oid): void
    {
        $this->requireStore($id);
        (new OrderModel())->markPaid((int)$oid);
        header('Location: /store/' . $id . '/orders'); exit;
    }

    // ─────────────────────────────────────
    // CLIENTS
    // ─────────────────────────────────────
    public function clients(string $id): void
    {
        $store       = $this->requireStore($id);
        $clientModel = new \App\Models\StoreClientModel();
        $clients     = $clientModel->getByStore((int)$id);

        $this->render('store/clients', array_merge($this->base($store, 'clients'), [
            'title'   => 'Clients — ' . $store['name'],
            'clients' => $clients,
            'error'   => $_GET['error'] ?? null,
            'success' => $_GET['success'] ?? null,
        ]), 'store');
    }

    public function createClient(string $id): void
    {
        $this->requireStore($id);
        $name    = trim($_POST['name']    ?? '');
        $email   = trim($_POST['email']   ?? '');
        $phone   = trim($_POST['phone']   ?? '');
        $address = trim($_POST['address'] ?? '');
        $notes   = trim($_POST['notes']   ?? '');

        if (!$name) {
            header('Location: /store/' . $id . '/clients?error=' . urlencode('Le nom du client est obligatoire.'));
            exit;
        }

        $clientModel = new \App\Models\StoreClientModel();
        $clientModel->create((int)$id, $name, $email, $phone, $address, $notes);

        header('Location: /store/' . $id . '/clients?success=' . urlencode('Client ajouté avec succès.'));
        exit;
    }

    public function updateClient(string $id, string $cid): void
    {
        $this->requireStore($id);
        $name    = trim($_POST['name']    ?? '');
        $email   = trim($_POST['email']   ?? '');
        $phone   = trim($_POST['phone']   ?? '');
        $address = trim($_POST['address'] ?? '');
        $notes   = trim($_POST['notes']   ?? '');

        if (!$name) {
            header('Location: /store/' . $id . '/clients?error=' . urlencode('Le nom du client est obligatoire.'));
            exit;
        }

        $clientModel = new \App\Models\StoreClientModel();
        $clientModel->update((int)$cid, (int)$id, $name, $email, $phone, $address, $notes);

        header('Location: /store/' . $id . '/clients?success=' . urlencode('Client mis à jour.'));
        exit;
    }

    public function deleteClient(string $id, string $cid): void
    {
        $this->requireStore($id);
        $clientModel = new \App\Models\StoreClientModel();
        $clientModel->delete((int)$cid, (int)$id);

        header('Location: /store/' . $id . '/clients?success=' . urlencode('Client supprimé.'));
        exit;
    }

    public function sendNotification(string $id): void
    {
        $this->requireStore($id);
        $message = trim($_POST['message'] ?? '');
        $userIdsJson = $_POST['user_ids'] ?? '[]';
        $userIds = json_decode($userIdsJson, true) ?? [];
        
        if ($message && !empty($userIds)) {
            (new NotificationModel())->sendToMany($userIds, $message);
        }
        header('Location: /store/' . $id . '/clients?success=' . urlencode('Notification envoyée.'));
        exit;
    }
}