<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\TrainingModel;
use App\Models\LivestockTypeModel;

/**
 * Guide et fiches de formation — FTK16.
 * Accessible à tous les utilisateurs, y compris sans compte (Module 6 du
 * cahier des charges), à l'image de la Marketplace.
 */
class GuideController extends Controller
{
    public function index(): void
    {
        $trainingModel = new TrainingModel();
        $typeModel     = new LivestockTypeModel();

        $typeId = !empty($_GET['type']) ? (int)$_GET['type'] : null;

        $this->render('guide/index', [
            'title'    => 'Guide et fiches de formation',
            'trainings'=> $typeId ? $trainingModel->getByType($typeId) : $trainingModel->getAll(),
            'types'    => $typeModel->getAll(),
            'currentType' => $typeId,
        ], 'default');
    }

    public function show(string $id): void
    {
        $trainingModel = new TrainingModel();
        $training = $trainingModel->getById((int)$id);

        if (!$training) {
            $this->abort(404, "Cette fiche n'existe pas ou plus.");
        }

        $this->render('guide/show', [
            'title'    => $training['title'],
            'training' => $training,
        ], 'default');
    }
}
