<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdminModel;
use App\Models\TrainingModel;
use App\Models\LivestockTypeModel;
use App\Models\MarketReferencePriceModel;

class AdminController extends Controller
{
    /**
     * Garde de sécurité pour s'assurer que l'utilisateur est administrateur.
     */
    private function requireAdmin(): void
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['user_account_type'] ?? '') !== 'admin') {
            $this->redirect('/login');
        }
    }

    private function base(string $active): array
    {
        return [
            'active'    => $active,
            'user_name' => $_SESSION['user_name'] ?? 'Administrateur',
        ];
    }

    /**
     * Dashboard Administrateur - Aperçu des KPIs et activités.
     */
    public function dashboard(): void
    {
        $this->requireAdmin();
        $adminModel = new AdminModel();

        $stats       = $adminModel->getStats();
        $recentUsers = array_slice($adminModel->getAllUsers(), 0, 8);

        $this->render('admin/dashboard', array_merge($this->base('dashboard'), [
            'title'       => 'Tableau de bord Administrateur',
            'stats'       => $stats,
            'recentUsers' => $recentUsers,
        ]), 'admin');
    }

    /**
     * Gestion des Utilisateurs (Activation, désactivation, suppression, filtres).
     */
    public function users(): void
    {
        $this->requireAdmin();
        $adminModel = new AdminModel();

        $role   = $_GET['role']   ?? null;
        $search = $_GET['search'] ?? null;

        $users = $adminModel->getAllUsers($role, $search);

        $this->render('admin/users', array_merge($this->base('users'), [
            'title'        => 'Gestion des Utilisateurs',
            'users'        => $users,
            'currentRole'  => $role,
            'searchQuery'  => $search,
            'success'      => $_GET['success'] ?? null,
            'error'        => $_GET['error']   ?? null,
        ]), 'admin');
    }

    /**
     * Active, désactive ou bannit un utilisateur.
     */
    public function toggleUserStatus(string $id): void
    {
        $this->requireAdmin();
        $adminModel = new AdminModel();

        $status = $_POST['status'] ?? 'active';
        if ($adminModel->toggleUserStatus((int)$id, $status)) {
            $msg = ($status === 'active') ? 'Compte réactivé.' : 'Statut mis à jour (' . htmlspecialchars($status) . ').';
            $this->redirect('/admin/users?success=' . urlencode($msg));
        } else {
            $this->redirect('/admin/users?error=' . urlencode('Erreur lors du changement de statut.'));
        }
    }

    /**
     * Supprime un utilisateur.
     */
    public function deleteUser(string $id): void
    {
        $this->requireAdmin();
        $adminModel = new AdminModel();

        if ((int)$id === (int)$_SESSION['user_id']) {
            $this->redirect('/admin/users?error=' . urlencode('Vous ne pouvez pas supprimer votre propre compte admin.'));
            return;
        }

        if ($adminModel->deleteUser((int)$id)) {
            $this->redirect('/admin/users?success=' . urlencode('Utilisateur supprimé avec succès.'));
        } else {
            $this->redirect('/admin/users?error=' . urlencode('Impossible de supprimer cet utilisateur.'));
        }
    }

    /**
     * Liste des formations et guides (`trainings`).
     */
    public function trainings(): void
    {
        $this->requireAdmin();
        $trainingModel = new TrainingModel();

        $this->render('admin/trainings', array_merge($this->base('trainings'), [
            'title'     => 'Gestion des Formations & Guides',
            'trainings' => $trainingModel->getAll(),
            'success'   => $_GET['success'] ?? null,
            'error'     => $_GET['error']   ?? null,
        ]), 'admin');
    }

    /**
     * Formulaire d'ajout d'une formation.
     */
    public function newTraining(): void
    {
        $this->requireAdmin();
        $typeModel = new LivestockTypeModel();

        $this->render('admin/training_form', array_merge($this->base('trainings'), [
            'title'    => 'Ajouter une formation',
            'types'    => $typeModel->getAll(),
            'training' => null,
            'error'    => null,
        ]), 'admin');
    }

    public function createTraining(): void
    {
        $this->requireAdmin();
        $typeId  = (int)($_POST['livestock_type_id'] ?? 0);
        $title   = trim($_POST['title']   ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($typeId <= 0 || !$title || !$content) {
            $typeModel = new LivestockTypeModel();
            $this->render('admin/training_form', array_merge($this->base('trainings'), [
                'title'    => 'Ajouter une formation',
                'types'    => $typeModel->getAll(),
                'training' => null,
                'error'    => 'Tous les champs obligatoires doivent être remplis.',
            ]), 'admin');
            return;
        }

        $trainingModel = new TrainingModel();
        $trainingModel->create($typeId, $title, $content);

        $this->redirect('/admin/trainings?success=' . urlencode('Formation ajoutée avec succès.'));
    }

    /**
     * Formulaire de modification d'une formation.
     */
    public function editTraining(string $id): void
    {
        $this->requireAdmin();
        $trainingModel = new TrainingModel();
        $typeModel     = new LivestockTypeModel();

        $training = $trainingModel->getById((int)$id);
        if (!$training) {
            $this->redirect('/admin/trainings');
            return;
        }

        $this->render('admin/training_form', array_merge($this->base('trainings'), [
            'title'    => 'Modifier la formation',
            'types'    => $typeModel->getAll(),
            'training' => $training,
            'error'    => null,
        ]), 'admin');
    }

    public function updateTraining(string $id): void
    {
        $this->requireAdmin();
        $typeId  = (int)($_POST['livestock_type_id'] ?? 0);
        $title   = trim($_POST['title']   ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($typeId <= 0 || !$title || !$content) {
            $trainingModel = new TrainingModel();
            $typeModel     = new LivestockTypeModel();
            $this->render('admin/training_form', array_merge($this->base('trainings'), [
                'title'    => 'Modifier la formation',
                'types'    => $typeModel->getAll(),
                'training' => $trainingModel->getById((int)$id),
                'error'    => 'Tous les champs obligatoires doivent être remplis.',
            ]), 'admin');
            return;
        }

        $trainingModel = new TrainingModel();
        $trainingModel->update((int)$id, $typeId, $title, $content);

        $this->redirect('/admin/trainings?success=' . urlencode('Formation mise à jour.'));
    }

    /**
     * Suppression d'une formation.
     */
    public function deleteTraining(string $id): void
    {
        $this->requireAdmin();
        $trainingModel = new TrainingModel();
        $trainingModel->delete((int)$id);

        $this->redirect('/admin/trainings?success=' . urlencode('Formation supprimée.'));
    }

    /**
     * Prix de référence marché utilisés par le module Simulation (UC-04) :
     * coût aliment/kg, coût acquisition/animal, prix vente/kg — par type
     * d'élevage. Remplace les anciennes constantes codées en dur.
     */
    public function marketPrices(): void
    {
        $this->requireAdmin();
        $priceModel = new MarketReferencePriceModel();

        $this->render('admin/market_prices', array_merge($this->base('market-prices'), [
            'title'  => 'Prix de référence marché (simulations)',
            'prices' => $priceModel->getAll(),
            'success'=> $_GET['success'] ?? null,
            'error'  => $_GET['error']   ?? null,
        ]), 'admin');
    }

    public function updateMarketPrice(string $id): void
    {
        $this->requireAdmin();
        $priceModel = new MarketReferencePriceModel();

        $foodPrice       = (float)($_POST['food_price_per_kg'] ?? 0);
        $acquisitionCost = (float)($_POST['acquisition_cost']  ?? 0);
        $salePrice       = (float)($_POST['sale_price_per_kg'] ?? 0);

        if ($foodPrice <= 0 || $acquisitionCost <= 0 || $salePrice <= 0) {
            $this->redirect('/admin/market-prices?error=' . urlencode('Les prix doivent être des nombres positifs.'));
            return;
        }

        $priceModel->update((int)$id, $foodPrice, $acquisitionCost, $salePrice, (int)$_SESSION['user_id']);
        $this->redirect('/admin/market-prices?success=' . urlencode('Prix de référence mis à jour.'));
    }
}
