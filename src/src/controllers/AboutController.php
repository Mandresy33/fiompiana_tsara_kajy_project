<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;

class AboutController extends Controller {
    public function index(): void {
        $page = new Page();
        $data = $page->getAboutData();

        $this->render('about', [
            'title'         => $data['title'],
            'description'   => $data['description'],
            'mission_title' => $data['mission_title'],
            'missions'      => $data['missions'],
            'vision_title'  => $data['vision_title'],
            'visions'       => $data['visions'],
        ]);
    }
}