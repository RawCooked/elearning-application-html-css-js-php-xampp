<?php
require_once __DIR__ . '/../models/Formation.php';

class HomeController {
    public function index(): void {
        $popular  = Formation::popular(3);
        $featured = Formation::all(['sort' => '']);
        $featured = array_slice($featured, 0, 6);
        require __DIR__ . '/../views/front/home.php';
    }

    public function listing(): void {
        $filters = [
            'q'          => trim($_GET['q'] ?? ''),
            'difficulty' => $_GET['difficulty'] ?? '',
            'sort'       => $_GET['sort'] ?? '',
        ];
        $formations = Formation::all($filters);
        require __DIR__ . '/../views/front/listing.php';
    }
}
