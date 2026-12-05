<?php
namespace App\Controllers;

class EditorController {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $roomId = $_GET['room'] ?? 'default_room';
        
        require_once __DIR__ . '/../Views/editor.php';
    }
}