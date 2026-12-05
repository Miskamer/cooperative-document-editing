<?php
namespace App\Controllers;

class MainController {
    public function index() {
        require_once __DIR__ . '/../Views/main.php';
    }
}