<?php
namespace App\Models;

use App\Core\Model;

class Page extends Model {
    public function getHomeData(): array {
        // Données statiques pour l'exemple
        // Remplacez par une requête DB via $this->db si besoin
        return [
            'title'    => 'Bienvenue sur notre site',
            'subtitle' => 'Une application PHP MVC propre et simple.',
            'features' => [
                ['icon' => '⚡', 'title' => 'Rapide',  'desc' => 'Architecture légère sans overhead.'],
                ['icon' => '🔒', 'title' => 'Sécurisé', 'desc' => 'Bonnes pratiques intégrées dès le départ.'],
                ['icon' => '🧩', 'title' => 'Modulaire', 'desc' => 'Chaque composant est indépendant.'],
            ],
        ];
    }
}