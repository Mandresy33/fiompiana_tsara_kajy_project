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
    public function project(): void {
        $page = new Page();
        $data = $page->getProjectData();

        $this->render('project', [
            'title' => $data['title'],
            'description' => $data['description'],
            'first_module_title' => $data['first_module_title'],
            'first_module_desc' => $data['first_module_desc'],
            'second_module_title' => $data['second_module_title'],
            'second_module_desc' => $data['second_module_desc'],
            'third_module_title' => $data['third_module_title'],
            'third_module_desc' => $data['third_module_desc'],
        ]);
    }
}