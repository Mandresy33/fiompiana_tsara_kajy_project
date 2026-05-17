<?php
namespace App\Models;

use App\Core\Model;

class Page extends Model {
    public function getHomeData(): array {
        // Données statiques pour l'exemple
        // Remplacez par une requête DB via $this->db si besoin
        return [
            'title'    => 'Ndeha',
            'subtitle' => 'e-ompy',
            'description' => 'Tosika ho an\'ny tantsaha Malagasy',
        ];
    }
}