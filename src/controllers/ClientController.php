<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ClientModel;
use App\Models\DemandModel;
use App\Models\FarmerProductModel;

class ClientController extends Controller
{
    // ─────────────────────────────────────
    // GARDE — vérifie session + rôle client
    // ─────────────────────────────────────
    private function requireClient(): int
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['user_account_type'] ?? '') !== 'client') {
            $this->redirect('/login');
        }
        $clientModel = new ClientModel();
        $clientId = $clientModel->getClientIdByUserId((int)$_SESSION['user_id']);
        if (!$clientId) {
            $this->redirect('/login');
        }
        return (int)$clientId;
    }

    private function base(string $active): array
    {
        return [
            'active'    => $active,
            'user_name' => $_SESSION['user_name'] ?? '',
        ];
    }

    // ─────────────────────────────────────
    // FTK12 — Mes demandes (liste)
    // ─────────────────────────────────────
    public function index(): void
    {
        $clientId    = $this->requireClient();
        $demandModel = new DemandModel();

        $this->render('client/demands', array_merge($this->base('demands'), [
            'title'   => 'Mes demandes',
            'demands' => $demandModel->getByClient($clientId),
            'counts'  => $demandModel->countByStatus($clientId),
        ]), 'client');
    }

    // ─────────────────────────────────────
    // FTK12 — Formulaire de nouvelle demande
    // ─────────────────────────────────────
    public function newDemand(): void
    {
        $this->requireClient();
        $productModel = new FarmerProductModel();

        $this->render('client/demand_form', array_merge($this->base('demands'), [
            'title'    => 'Nouvelle demande',
            'products' => $productModel->getAllProducts(),
            'demand'   => null,
            'error'    => null,
        ]), 'client');
    }

    public function createDemand(): void
    {
        $clientId = $this->requireClient();

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = trim($_POST['quantity']   ?? '');
        $unitPrice = trim($_POST['unit_price'] ?? '');

        $error = null;
        if ($productId <= 0) {
            $error = "Veuillez choisir un produit.";
        } elseif (!is_numeric($quantity) || (float)$quantity <= 0) {
            $error = "La quantité doit être un nombre positif.";
        } elseif (!is_numeric($unitPrice) || (float)$unitPrice <= 0) {
            $error = "Le prix proposé doit être un nombre positif.";
        }

        if ($error) {
            $productModel = new FarmerProductModel();
            $this->render('client/demand_form', array_merge($this->base('demands'), [
                'title'    => 'Nouvelle demande',
                'products' => $productModel->getAllProducts(),
                'demand'   => null,
                'error'    => $error,
            ]), 'client');
            return;
        }

        $demandModel = new DemandModel();
        $demandModel->create($clientId, $productId, (float)$quantity, (float)$unitPrice);

        $this->redirect('/client/demands');
    }

    // ─────────────────────────────────────
    // FTK13 — Consultation détaillée
    // ─────────────────────────────────────
    public function show(string $id): void
    {
        $clientId    = $this->requireClient();
        $demandModel = new DemandModel();

        if (!$demandModel->belongsToClient((int)$id, $clientId)) {
            $this->abort(404, "Demande introuvable.");
        }

        $this->render('client/demand_show', array_merge($this->base('demands'), [
            'title'  => 'Détail de la demande',
            'demand' => $demandModel->getById((int)$id),
        ]), 'client');
    }

    // ─────────────────────────────────────
    // FTK13 — Modification
    // ─────────────────────────────────────
    public function editDemand(string $id): void
    {
        $clientId     = $this->requireClient();
        $demandModel  = new DemandModel();
        $productModel = new FarmerProductModel();

        if (!$demandModel->belongsToClient((int)$id, $clientId)) {
            $this->abort(404, "Demande introuvable.");
        }

        $this->render('client/demand_form', array_merge($this->base('demands'), [
            'title'    => 'Modifier la demande',
            'products' => $productModel->getAllProducts(),
            'demand'   => $demandModel->getById((int)$id),
            'error'    => null,
        ]), 'client');
    }

    public function updateDemand(string $id): void
    {
        $clientId    = $this->requireClient();
        $demandModel = new DemandModel();

        if (!$demandModel->belongsToClient((int)$id, $clientId)) {
            $this->abort(404, "Demande introuvable.");
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = trim($_POST['quantity']   ?? '');
        $unitPrice = trim($_POST['unit_price'] ?? '');

        $error = null;
        if ($productId <= 0) {
            $error = "Veuillez choisir un produit.";
        } elseif (!is_numeric($quantity) || (float)$quantity <= 0) {
            $error = "La quantité doit être un nombre positif.";
        } elseif (!is_numeric($unitPrice) || (float)$unitPrice <= 0) {
            $error = "Le prix proposé doit être un nombre positif.";
        }

        if ($error) {
            $productModel = new FarmerProductModel();
            $this->render('client/demand_form', array_merge($this->base('demands'), [
                'title'    => 'Modifier la demande',
                'products' => $productModel->getAllProducts(),
                'demand'   => $demandModel->getById((int)$id),
                'error'    => $error,
            ]), 'client');
            return;
        }

        $demandModel->update((int)$id, $productId, (float)$quantity, (float)$unitPrice);
        $this->redirect('/client/demands');
    }

    // ─────────────────────────────────────
    // FTK13 — Suppression
    // ─────────────────────────────────────
    public function deleteDemand(string $id): void
    {
        $clientId    = $this->requireClient();
        $demandModel = new DemandModel();

        if ($demandModel->belongsToClient((int)$id, $clientId)) {
            $demandModel->delete((int)$id);
        }

        $this->redirect('/client/demands');
    }
}
