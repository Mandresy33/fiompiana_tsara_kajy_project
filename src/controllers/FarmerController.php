<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Enums;
use App\Models\FarmerModel;
use App\Models\ProjectModel;
use App\Models\LivestockTypeModel;
use App\Models\SimulationModel;
use App\Models\MarketReferencePriceModel;
use App\Models\DailyMonitoringModel;
use App\Models\FinancialIndicatorModel;
use App\Models\AlertModel;
use App\Models\DemandModel;
use App\Models\FarmerProductModel;

class FarmerController extends Controller
{
    // ─────────────────────────────────────
    // GARDE — vérifie session + rôle éleveur
    // ─────────────────────────────────────
    private function requireFarmer(): int
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['user_account_type'] ?? '') !== 'farmer') {
            header('Location: /login');
            exit;
        }
        $farmerModel = new FarmerModel();
        $farmerId = $farmerModel->getFarmerIdByUserId((int)$_SESSION['user_id']);
        if (!$farmerId) {
            header('Location: /login');
            exit;
        }
        return (int)$farmerId;
    }

    /** Charge le projet et vérifie qu'il appartient bien à l'éleveur connecté */
    private function requireProject(int $farmerId, string $id): array
    {
        $projectModel = new ProjectModel();
        if (!$projectModel->belongsTo((int)$id, $farmerId)) {
            http_response_code(403);
            echo "Accès refusé.";
            exit;
        }
        $project = $projectModel->getById((int)$id);
        if (!$project) {
            http_response_code(404);
            echo "Projet introuvable.";
            exit;
        }
        return $project;
    }

    private function base(int $farmerId, string $active): array
    {
        $unread = (new AlertModel())->countUnread($farmerId);
        return [
            'active'         => $active,
            'user_name'      => $_SESSION['user_name'] ?? '',
            'unread_alerts'  => $unread,
        ];
    }

    public function normalizeProjectStatus(string $status): string
    {
        $key = strtolower(trim($status));

        return match ($key) {
            'started', 'start', 'active', 'inprogress', 'in_progress', 'ongoing' => Enums::STATUS_IN_PROGRESS,
            'draft', 'notstarted', 'not_started', 'pending', 'new', '' => Enums::STATUS_NOT_STARTED,
            'completed', 'complete', 'finished', 'done' => Enums::STATUS_FINISHED,
            'cancelled', 'canceled', 'suspended', 'stopped', 'paused' => Enums::STATUS_SUSPENDED,
            default => $status,
        };
    }

    // ─────────────────────────────────────
    // P-04 — MES PROJETS (liste)
    // ─────────────────────────────────────
    public function projects(): void
    {
        $farmerId     = $this->requireFarmer();
        $projectModel = new ProjectModel();

        $status  = $_GET['status'] ?? null;
        $status  = in_array($status, [
            Enums::STATUS_NOT_STARTED, Enums::STATUS_IN_PROGRESS,
            Enums::STATUS_FINISHED, Enums::STATUS_SUSPENDED,
        ], true) ? $status : null;

        $this->render('farmer/projects', array_merge($this->base($farmerId, 'projects'), [
            'title'    => 'Mes projets',
            'projects' => $projectModel->getByFarmer($farmerId, $status),
            'counts'   => $projectModel->countByStatus($farmerId),
            'currentFilter' => $status,
            'statusLabels'  => Enums::STATUS_LABELS,
        ]), 'farmer');
    }

    // ─────────────────────────────────────
    // P-05 — FORMULAIRE NOUVEAU PROJET
    // ─────────────────────────────────────
    public function newProject(): void
    {
        $farmerId = $this->requireFarmer();
        $typeModel = new LivestockTypeModel();

        $this->render('farmer/project_form', array_merge($this->base($farmerId, 'projects'), [
            'title' => 'Nouveau projet',
            'types' => $typeModel->getAll(),
            'error' => null,
            'old'   => [],
        ]), 'farmer');
    }

    public function createProject(): void
    {
        $farmerId  = $this->requireFarmer();
        $typeModel = new LivestockTypeModel();

        $name             = trim($_POST['name'] ?? '');
        $initialBudget    = trim($_POST['inital_budget'] ?? '');
        $objectif         = trim($_POST['objectif'] ?? '');
        $typeId           = (int)($_POST['types'] ?? 0);
        $expectedEndDate  = trim($_POST['expected_end_date'] ?? '') ?: null;
        $areaLocalisation = trim($_POST['area_localisation'] ?? '');

        $old = compact('name', 'initialBudget', 'objectif', 'typeId', 'expectedEndDate', 'areaLocalisation');

        $error = null;
        if (empty($name) || empty($initialBudget) || empty($objectif) || empty($typeId) || empty($areaLocalisation)) {
            $error = 'Tous les champs obligatoires doivent être remplis (nom, budget, objectif, type d\'élevage, localisation).';
        } elseif (!is_numeric($initialBudget) || (float)$initialBudget <= 0) {
            $error = 'Le budget doit être un nombre positif.';
        }

        $livestockType = $typeId ? $typeModel->getById($typeId) : false;
        if (!$error && !$livestockType) {
            $error = 'Type d\'élevage invalide.';
        }

        if ($error) {
            $this->render('farmer/project_form', array_merge($this->base($farmerId, 'projects'), [
                'title' => 'Nouveau projet',
                'types' => $typeModel->getAll(),
                'error' => $error,
                'old'   => $old,
            ]), 'farmer');
            return;
        }

        // UC-04 : calcule la simulation avant de créer le projet
        $simulationModel = new SimulationModel();
        $result = $simulationModel->simulate((float)$initialBudget, $livestockType);
        $simulationId = $simulationModel->create(
            (int)$_SESSION['user_id'],
            'Simulation — ' . $name,
            $result
        );

        $projectModel = new ProjectModel();
        $projectId = $projectModel->create(
            $farmerId,
            $name,
            (float)$initialBudget,
            $objectif,
            $simulationId,
            $typeId,
            $expectedEndDate,
            $areaLocalisation
        );

        header('Location: /farmer/projects/' . $projectId . '/simulation');
        exit;
    }

    // ─────────────────────────────────────
    // P-06 — RAPPORT DE SIMULATION
    // ─────────────────────────────────────
    public function simulationReport(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);

        $simulation = (new SimulationModel())->getById((int)$project['simulation_id']);

        $this->render('farmer/simulation_report', array_merge($this->base($farmerId, 'projects'), [
            'title'      => 'Simulation — ' . $project['name'],
            'project'    => $project,
            'project_status' => $this->normalizeProjectStatus((string)$project['status']),
            'simulation' => $simulation,
            'statusLabels' => Enums::STATUS_LABELS,
        ]), 'farmer');
    }

    // ─────────────────────────────────────
    // P-07 — VALIDATION / DÉMARRAGE DU PROJET
    // ─────────────────────────────────────
    public function validateProject(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);
        $projectStatus = $this->normalizeProjectStatus((string)$project['status']);

        if ($projectStatus !== Enums::STATUS_NOT_STARTED) {
            header('Location: /farmer/projects/' . $id);
            exit;
        }

        $projectModel = new ProjectModel();
        $projectModel->activate((int)$id);

        // Point de départ du tableau de bord financier (P-09) : recalcule
        // la simulation pour connaître le nombre d'animaux de référence
        // (non stocké tel quel en base — voir SimulationModel::simulate).
        $result = (new SimulationModel())->simulate((float)$project['inital_budget'], [
            'day_cycle_duration'     => $project['day_cycle_duration'],
            'ratio_food_cost'        => $project['ratio_food_cost'],
            'target_sales_weight'    => $project['target_sales_weight'],
            'std_mortality_rate_pct' => $project['std_mortality_rate_pct'],
        ]);

        $prices = (new MarketReferencePriceModel())->getForLivestockType(
            isset($project['types']) ? (int)$project['types'] : null
        );

        (new FinancialIndicatorModel())->create(
            (int)$id,
            0.0,
            0.0,
            $result['estimated_weight'] * (float)$prices['sale_price_per_kg'],
            $result['estimated_profit'],
            $result['num_animals_optimal']
        );

        header('Location: /farmer/projects/' . $id);
        exit;
    }

    // ─────────────────────────────────────
    // P-08 — ANNULATION DU PROJET
    // ─────────────────────────────────────
    public function cancelConfirm(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);

        $this->render('farmer/cancel_confirm', array_merge($this->base($farmerId, 'projects'), [
            'title'   => 'Annuler le projet',
            'project' => $project,
        ]), 'farmer');
    }

    public function cancelProject(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);

        $confirmName = trim($_POST['confirm_name'] ?? '');
        if ($confirmName !== $project['name']) {
            $this->render('farmer/cancel_confirm', array_merge($this->base($farmerId, 'projects'), [
                'title'   => 'Annuler le projet',
                'project' => $project,
                'error'   => 'Le nom saisi ne correspond pas au nom du projet. Annulation non confirmée.',
            ]), 'farmer');
            return;
        }

        (new ProjectModel())->cancel((int)$id);
        header('Location: /farmer/projects');
        exit;
    }

    /** Reprend un projet suspendu → repasse en cours (fonctionnalité manquante) */
    public function resumeProject(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);
        $projectStatus = $this->normalizeProjectStatus((string)$project['status']);

        if ($projectStatus === Enums::STATUS_SUSPENDED) {
            (new ProjectModel())->resume((int)$id);
        }

        header('Location: /farmer/projects/' . $id);
        exit;
    }

    // ─────────────────────────────────────
    // P-09 — TABLEAU DE BORD FINANCIER
    // ─────────────────────────────────────
    public function dashboard(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);

        $indicators = (new FinancialIndicatorModel())->getByProject((int)$id);
        $latest     = end($indicators) ?: null;
        $cumulative = (new DailyMonitoringModel())->getCumulativeStats((int)$id);
        $monitorings = (new DailyMonitoringModel())->getByProject((int)$id);
        $projectStatus = $this->normalizeProjectStatus((string)$project['status']);

        $chartFinance = array_map(static fn($indicator) => [
            'date' => date('d/m', strtotime($indicator['calcul_date'])),
            'real' => (float)$indicator['real_total_cost'],
        ], $indicators);

        $chartPerformance = array_map(static fn($indicator) => [
            'date'   => date('d/m', strtotime($indicator['calcul_date'])),
            'profit' => (float)$indicator['estimatedProfit'],
            'alive'  => (int)$indicator['num_animal_alive'],
        ], $indicators);

        // Mortalité par jour de suivi (ordre chronologique pour le graphique)
        $chartMortality = array_map(static fn($m) => [
            'date'      => date('d/m', strtotime($m['monitoringDate'])),
            'mortality' => (int)$m['mortality_number'],
        ], array_reverse($monitorings));

        $initialAnimalsEstimate = max(0, (int)($latest['num_animal_alive'] ?? 0) + (int)($cumulative['total_mortality'] ?? 0));
        $dashPrices = (new MarketReferencePriceModel())->getForLivestockType(
            isset($project['types']) ? (int)$project['types'] : null
        );
        $expenseBreakdown = [
            ['label' => 'Aliments', 'value' => max(0, (float)($cumulative['total_food_quantity'] ?? 0) * (float)$dashPrices['food_price_per_kg'])],
            ['label' => 'Dépenses additionnelles', 'value' => max(0, (float)($cumulative['total_additional_expense'] ?? 0))],
            ['label' => 'Acquisition', 'value' => $initialAnimalsEstimate * (float)$dashPrices['acquisition_cost']],
        ];

        // Budget consommé (P-04/P-09) : sert à la barre de progression du dashboard
        $budgetInitial  = (float)$project['inital_budget'];
        $budgetConsumed = (float)($latest['real_total_cost'] ?? 0);
        $budgetRatio    = $budgetInitial > 0 ? min(999, round(($budgetConsumed / $budgetInitial) * 100)) : 0;

        $this->render('farmer/dashboard', array_merge($this->base($farmerId, 'projects'), [
            'title'      => 'Dashboard — ' . $project['name'],
            'project'    => $project,
            'project_status' => $projectStatus,
            'indicators' => $indicators,
            'latest'     => $latest,
            'cumulative' => $cumulative,
            'statusLabels' => Enums::STATUS_LABELS,
            'chartFinance' => $chartFinance,
            'chartPerformance' => $chartPerformance,
            'chartMortality' => $chartMortality,
            'budgetInitial'  => $budgetInitial,
            'budgetConsumed' => $budgetConsumed,
            'budgetRatio'    => $budgetRatio,
            'expenseBreakdown' => $expenseBreakdown,
        ]), 'farmer');
    }

    /** Export simplifié CSV des indicateurs financiers (base pour un futur export PDF/Excel — P-09) */
    public function exportFinancials(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);
        $indicators = (new FinancialIndicatorModel())->getByProject((int)$id);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="dashboard_' . preg_replace('/\W+/', '_', $project['name']) . '.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Date', 'Coût réel total (Ar)', 'Coût par animal (Ar)', 'Prix de vente recommandé (Ar)', 'Profit estimé (Ar)', 'Animaux vivants']);
        foreach ($indicators as $row) {
            fputcsv($out, [
                $row['calcul_date'],
                $row['real_total_cost'],
                $row['costPerAnimal'],
                $row['salePriceRec'],
                $row['estimatedProfit'],
                $row['num_animal_alive'],
            ]);
        }
        fclose($out);
        exit;
    }

    // ─────────────────────────────────────
    // P-10 — SUIVI JOURNALIER
    // ─────────────────────────────────────
    public function dailyMonitoring(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);

        $entries = (new DailyMonitoringModel())->getByProject((int)$id);

        $this->render('farmer/monitoring', array_merge($this->base($farmerId, 'projects'), [
            'title'   => 'Suivi journalier — ' . $project['name'],
            'project' => $project,
            'project_status' => $this->normalizeProjectStatus((string)$project['status']),
            'entries' => $entries,
            'error'   => null,
        ]), 'farmer');
    }

    public function storeDailyMonitoring(string $id): void
    {
        $farmerId = $this->requireFarmer();
        $project  = $this->requireProject($farmerId, $id);
        $projectStatus = $this->normalizeProjectStatus((string)$project['status']);

        if ($projectStatus !== Enums::STATUS_IN_PROGRESS) {
            header('Location: /farmer/projects/' . $id . '/monitoring');
            exit;
        }

        $monitoringDate    = trim($_POST['monitoring_date'] ?? date('Y-m-d'));
        $mortalityNumber   = (int)($_POST['mortality_number'] ?? 0);
        $foodQuantity      = (float)($_POST['food_quantity'] ?? 0);
        $additionalExpense = (float)($_POST['additional_expense'] ?? 0);
        $remark            = trim($_POST['remark'] ?? '') ?: null;

        if ($mortalityNumber < 0 || $foodQuantity < 0 || $additionalExpense < 0) {
            $entries = (new DailyMonitoringModel())->getByProject((int)$id);
            $this->render('farmer/monitoring', array_merge($this->base($farmerId, 'projects'), [
                'title'   => 'Suivi journalier — ' . $project['name'],
                'project' => $project,
                'entries' => $entries,
                'error'   => 'Les valeurs saisies doivent être positives.',
            ]), 'farmer');
            return;
        }

        $monitoringModel = new DailyMonitoringModel();
        $monitorId = $monitoringModel->create(
            (int)$id, $monitoringDate, $mortalityNumber, $foodQuantity, $additionalExpense, $remark
        );

        // Recalcule les indicateurs financiers réels (UC-07 / UC-08)
        $cumulative = $monitoringModel->getCumulativeStats((int)$id);
        $simResult  = (new SimulationModel())->simulate((float)$project['inital_budget'], [
            'day_cycle_duration'     => $project['day_cycle_duration'],
            'ratio_food_cost'        => $project['ratio_food_cost'],
            'target_sales_weight'    => $project['target_sales_weight'],
            'std_mortality_rate_pct' => $project['std_mortality_rate_pct'],
        ]);
        $initialAnimals = $simResult['num_animals_optimal'];
        $numAliveNow    = max(0, $initialAnimals - (int)$cumulative['total_mortality']);

        $prices = (new MarketReferencePriceModel())->getForLivestockType(
            isset($project['types']) ? (int)$project['types'] : null
        );

        $realTotalCost = ((float)$cumulative['total_food_quantity'] * $prices['food_price_per_kg'])
                        + (float)$cumulative['total_additional_expense']
                        + ($initialAnimals * $prices['acquisition_cost']);
        $costPerAnimal   = $numAliveNow > 0 ? $realTotalCost / $numAliveNow : 0;
        $salePriceRec    = $project['target_sales_weight'] * $prices['sale_price_per_kg'];
        $estimatedProfit = ($numAliveNow * $salePriceRec) - $realTotalCost;

        (new FinancialIndicatorModel())->create(
            (int)$id, $realTotalCost, $costPerAnimal, $salePriceRec, $estimatedProfit, $numAliveNow
        );

        // UC-09 : génère les alertes intelligentes liées à ce suivi
        (new AlertModel())->generateForMonitoring(
            $monitorId,
            (int)$id,
            (int)$cumulative['total_mortality'],
            $initialAnimals,
            (float)$project['std_mortality_rate_pct'],
            $realTotalCost,
            (float)$project['inital_budget']
        );

        header('Location: /farmer/projects/' . $id . '/monitoring');
        exit;
    }

    // ─────────────────────────────────────
    // P-11 — CENTRE D'ALERTES INTELLIGENTES
    // ─────────────────────────────────────
    public function alertsCenter(): void
    {
        $farmerId  = $this->requireFarmer();
        $alertModel = new AlertModel();

        $this->render('farmer/alerts', array_merge($this->base($farmerId, 'alerts'), [
            'title'  => 'Centre d\'alertes',
            'alerts' => $alertModel->getByFarmer($farmerId),
            'levelLabels' => Enums::LEVEL_LABELS,
            'typeLabels'  => Enums::ALERT_TYPE_LABELS,
        ]), 'farmer');
    }

    public function markAlertRead(string $id): void
    {
        $this->requireFarmer();
        (new AlertModel())->markRead((int)$id);
        header('Location: /farmer/alerts');
        exit;
    }

    // ─────────────────────────────────────
    // P-12 — HISTORIQUE DES PROJETS
    // ─────────────────────────────────────
    public function history(): void
    {
        $farmerId = $this->requireFarmer();
        $projectModel = new ProjectModel();

        $this->render('farmer/history', array_merge($this->base($farmerId, 'history'), [
            'title'    => 'Historique des projets',
            'projects' => $projectModel->getHistory($farmerId),
            'statusLabels' => Enums::STATUS_LABELS,
        ]), 'farmer');
    }

    // ─────────────────────────────────────
    // FTK13/17 — DEMANDES CLIENTS (E-vidy côté éleveur)
    // Parcourt les demandes d'achat ouvertes ; met en avant celles qui
    // correspondent aux spécialités déclarées par l'éleveur.
    // ─────────────────────────────────────
    public function demandsList(): void
    {
        $farmerId    = $this->requireFarmer();
        $demandModel = new DemandModel();
        $productModel = new FarmerProductModel();

        $categoryId = !empty($_GET['category']) ? (int)$_GET['category'] : null;

        $this->render('farmer/demands', array_merge($this->base($farmerId, 'demands'), [
            'title'      => 'Demandes clients',
            'matching'   => $demandModel->getMatchingForFarmer($farmerId),
            'demands'    => $demandModel->getAvailable($categoryId),
            'categories' => $productModel->getAllCategories(),
            'currentCategory' => $categoryId,
        ]), 'farmer');
    }

    /** L'éleveur indique qu'il prend en charge une demande client (FTK13) */
    public function acceptDemand(string $id): void
    {
        $this->requireFarmer();
        $demandModel = new DemandModel();
        $demand = $demandModel->getById((int)$id);

        if ($demand && $demand['isAvailable']) {
            $demandModel->markFulfilled((int)$id);
        }

        $this->redirect('/farmer/demands');
    }
}
