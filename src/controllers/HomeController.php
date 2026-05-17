<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;

class HomeController extends Controller {
    public function index(): void {
        $page = new Page();
        $data = $page->getHomeData();

        $this->render('home', [
            'title'    => $data['title'],
            'subtitle' => $data['subtitle'],
            'description' => $data['description'],
        ]);
    }
}