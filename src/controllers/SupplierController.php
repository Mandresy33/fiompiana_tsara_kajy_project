<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\StoreModel;

class SupplierController extends Controller
{
    private function requireSupplier(): int
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['user_account_type'] ?? '') !== 'supplier') {
            header('Location: /login');
            exit;
        }
        $storeModel = new StoreModel();
        $supplierId = $storeModel->getSupplierIdByUserId((int)$_SESSION['user_id']);
        if (!$supplierId) {
            header('Location: /login');
            exit;
        }
        return (int)$supplierId;
    }

    public function dashboard(): void
    {
        $supplierId = $this->requireSupplier();
        $storeModel = new StoreModel();
        $stores     = $storeModel->getBySupplier($supplierId);

        $this->render('supplier/dashboard', [
            'title'      => 'Mes magasins',
            'stores'     => $stores,
            'user_name'  => $_SESSION['user_name'] ?? 'Supplier',
            'supplier_id'=> $supplierId,
        ], 'supplier');
    }

    public function newStore(): void
    {
        $this->requireSupplier();
        $this->render('supplier/new_store', [
            'title' => 'Nouveau magasin',
            'error' => null,
            'old'   => [],
            'user_name' => $_SESSION['user_name'] ?? '',
        ], 'supplier');
    }

    public function createStore(): void
    {
        $supplierId  = $this->requireSupplier();
        $name        = trim($_POST['name']        ?? '');
        $description = trim($_POST['description'] ?? '');
        $localisation= trim($_POST['localisation']?? '');

        if (empty($name)) {
            $this->render('supplier/new_store', [
                'title' => 'Nouveau magasin',
                'error' => 'Le nom du magasin est obligatoire.',
                'old'   => compact('name', 'description', 'localisation'),
                'user_name' => $_SESSION['user_name'] ?? '',
            ], 'supplier');
            return;
        }

        $storeModel = new StoreModel();
        $ok = $storeModel->create($supplierId, $name, $description, $localisation);

        if ($ok) {
            header('Location: /supplier/dashboard');
            exit;
        }

        $this->render('supplier/new_store', [
            'title' => 'Nouveau magasin',
            'error' => 'Échec de la création. Réessayez.',
            'old'   => compact('name', 'description', 'localisation'),
            'user_name' => $_SESSION['user_name'] ?? '',
        ], 'supplier');
    }
    public function editStore(string $id): void
{
    $supplierId = $this->requireSupplier();
    $storeModel = new StoreModel();

    // Sécurité : vérifier que le store appartient à ce supplier
    if (!$storeModel->belongsTo((int)$id, $supplierId)) {
        http_response_code(403);
        echo "Accès refusé.";
        return;
    }

    $store = $storeModel->getById((int)$id);

    $this->render('supplier/edit_store', [
        'title'     => 'Modifier le magasin',
        'store'     => $store,
        'error'     => null,
        'user_name' => $_SESSION['user_name'] ?? '',
    ], 'supplier');
}

    public function updateStore(string $id): void
    {
        $supplierId = $this->requireSupplier();
        $storeModel = new StoreModel();

        if (!$storeModel->belongsTo((int)$id, $supplierId)) {
            http_response_code(403);
            echo "Accès refusé.";
            return;
        }

        $name         = trim($_POST['name']         ?? '');
        $description  = trim($_POST['description']  ?? '');
        $localisation = trim($_POST['localisation'] ?? '');

        if (empty($name)) {
            $store = $storeModel->getById((int)$id);
            $this->render('supplier/edit_store', [
                'title'     => 'Modifier le magasin',
                'store'     => array_merge($store, compact('name','description','localisation')),
                'error'     => 'Le nom est obligatoire.',
                'user_name' => $_SESSION['user_name'] ?? '',
            ], 'supplier');
            return;
        }

        $storeModel->update((int)$id, $name, $description, $localisation);
        header('Location: /supplier/dashboard');
        exit;
    }

    public function deleteStore(string $id): void
    {
        $supplierId = $this->requireSupplier();
        $storeModel = new StoreModel();

        if (!$storeModel->belongsTo((int)$id, $supplierId)) {
            http_response_code(403);
            echo "Accès refusé.";
            return;
        }

        $storeModel->delete((int)$id);
        header('Location: /supplier/dashboard');
        exit;
    }
}