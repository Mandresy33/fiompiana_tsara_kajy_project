<?php
namespace App\Models;

use App\Core\Model;

class Page extends Model {
    public function getHomeData(): array {
        return [
            'title'       => 'Bienvenue sur',
            'subtitle'    => 'e-ompy',
            'description' => 'La plateforme numérique complète pour l\'écosystème de l\'élevage à Madagascar.',
        ];
    }

    public function getAboutData(): array {
        return [
            'title'         => 'À propos de nous',
            'description'   => 'Une plateforme innovante dédiée au développement et à la modernisation du secteur de l\'élevage.',
            'mission_title' => 'Nos Missions',
            'missions'      => [
                ['icon' => 'assets/images/icon/about/graphique-histogramme.svg', 'titre' => 'Développement', 'texte' => 'Accompagner les éleveurs dans la gestion optimale de leurs projets et de leur rentabilité.'],
                ['icon' => 'assets/images/icon/about/collaboration-dequipe.svg', 'titre' => 'Collaboration', 'texte' => 'Mettre en relation directe éleveurs, fournisseurs de matériel et acheteurs.'],
                ['icon' => 'assets/images/icon/about/remboursement-alt.svg', 'titre' => 'Économie', 'texte' => 'Maximiser la valeur ajoutée et les opportunités commerciales pour les producteurs.'],
            ],
            'vision_title'  => 'Notre Vision & Nos Objectifs',
            'visions'       => [
                ['icon' => 'assets/images/icon/about/vision1.png', 'titre' => 'Autonomie économique des producteurs', 'texte' => 'Des outils de simulation et de suivi journalier pour garantir une gestion financière rigoureuse.'],
                ['icon' => 'assets/images/icon/about/vision2.png', 'titre' => 'Modernisation de l\'élevage malgache', 'texte' => 'Accès simplifié aux intrants, équipements et formations techniques de qualité.'],
                ['icon' => 'assets/images/icon/about/vision3.png', 'titre' => 'Sécurité et souveraineté alimentaire', 'texte' => 'Une chaîne de valeur transparente du producteur au consommateur final.'],
            ],
        ];
    }

    public function getProjectData(): array {
        return [
            'title'               => 'Projet Fiompiana Tsara Kajy',
            'description'         => 'Plateforme numérique intégrée reliant éleveurs, fournisseurs d\'équipements et consommateurs.',
            'first_module_title'  => 'e-ompy · Élevage',
            'first_module_desc'   => 'Espace de gestion de projet, simulation technico-économique et suivi journalier des élevages.',
            'second_module_title' => 'e-varotra · Magasins',
            'second_module_desc'  => 'Marketplace et boutiques en ligne pour les fournisseurs d\'intrants et de matériel d\'élevage.',
            'third_module_title'  => 'e-vidy · Demandes d\'achat',
            'third_module_desc'   => 'Espace réservé aux clients pour publier leurs besoins et s\'approvisionner directement auprès des éleveurs.',
        ];
    }   
}