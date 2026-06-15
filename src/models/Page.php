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
    public function getAboutData(): array {
        // Données statiques pour l'exemple
        // Remplacez par une requête DB via $this->db si besoin
        return [
           'title'         => 'Mombamomba anay',
            'description'   => 'Tetikasa voatokana manokana ho an\'ny sehatry ny fiompiana eto Madagasikara',
            'mission_title' => 'Ireo asanay',
            'missions'      => [
                ['icon' => 'assets/images/icon/about/graphique-histogramme.svg', 'titre' => 'Fampandrosoana', 'texte' => 'Manampy ny tantsaha amin\'ireo tetikasany'],
                ['icon' => 'assets/images/icon/about/collaboration-dequipe.svg', 'titre' => 'Fiarahamiasa',   'texte' => 'Fifandraisana mitondra fampandrosoana sy fivoarana ho an\'ny tantsaha rehetra'],
                ['icon' => 'assets/images/icon/about/remboursement-alt.svg', 'titre' => 'Toe-karena',     'texte' => 'Fampitomboana ny vokatra sy ny tombontsoam-barotra ho an\'ny mpamokatra malagasy '],
            ],
            'vision_title'        => 'Ny vina sy ny tanjonay',
            'visions'      => [
                ['icon' => 'assets/images/icon/about/vision1.png', 'titre' => 'Tantsaha mahaleotena ara-toekarena', 'texte' => 'Manampy ny tantsaha amin\'ireo tetikasany'],
                ['icon' => 'assets/images/icon/about/vision2.png', 'titre' => 'Fiompiana antoky ny fampandrosoana an\'ny Madagascar',   'texte' => 'Fifandraisana mitondra fampandrosoana sy fivoarana ho an\'ny tantsaha rehetra'],
                ['icon' => 'assets/images/icon/about/vision3.png', 'titre' => 'Fahaleovantena ara-tsakafo eto Madagasikara',     'texte' => 'Fampitomboana ny vokatra sy ny tombontsoam-barotra ho an\'ny mpamokatra malagasy '],
            ],
        ];
    }
    public function getProjectData(): array {
        return [
            'title' => 'Tetikasa Fiompiana Tsara Kajy',
            'description' => 'Plateforme nomerika iray izay mampifandray ny mpiompy, ireo mpamatsy momba ny fiompiana ary ireo mpanjifa tsotra na orinasa',
            'first_module_title' => 'e-ompy',
            'first_module_desc' => 'Sampana iray ahafahan\'ny mpiompy andraharaha ny tetikasa fiompiana izay ataony ka ahafahany miompy amin\'ny fomba maoderina sy mangarahara ary ahazoana tombony bebe kokoa',
            'second_module_title' => 'e-varotra',
            'second_module_desc' => 'Smpana iray ahafahan\'ny mpivarotra ireo fitaovana rehetra mifandraika amin\'ny fiompiana sy ny manodidina azy',
            'third_module_title' => 'e-vidy',
            'third_module_desc' => 'Sampana iray ahafahan\'ny mpanjifa mahazo vokatra fiompiana mivantana avy amin\'ny mpiompy na ireo mpivarotra',
        ];
    }   
}