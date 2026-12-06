<?php
namespace App\Controllers;

use App\Models\Database;
use App\Models\DocumentModel;

class EditorController {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $token = $_GET['token'] ?? '';
        $roomId = '';
        $content = '';
        $fileName = '';
        
        if (!empty($token)) {
            $db = Database::getInstance();
            
            $stmt = $db->prepare("SELECT file_id, name FROM files WHERE access_token = ?");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $file = $stmt->get_result()->fetch_assoc();
            
            if ($file) {
                $fileName = $file['name'];
                $roomId = 'doc_' . $file['file_id'];
                $filePath = __DIR__ . '/../../uploads/' . $roomId . '.docx';

                if (file_exists($filePath)) {
                    $content = DocumentModel::readContent($filePath);
                    
                    if (empty(trim($content))) {
                        $content = "Начните печатать здесь...";
                    }
                } else {
                    $content = "Файл не найден на диске";
                }
            } else {
                $content = "Файл не найден или ссылка недействительна";
            }
        } else {
            $content = "Не указан токен доступа";
        }
        
        require_once __DIR__ . '/../Views/editor.php';
    }
    
   public function save() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Не авторизован']);
            exit;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $token = $input['token'] ?? '';
        $content = $input['content'] ?? '';
        
        if (!empty($token)) {
            $db = Database::getInstance();
            
            $stmt = $db->prepare("SELECT file_id FROM files WHERE access_token = ?");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $file = $stmt->get_result()->fetch_assoc();
            
            if ($file) {
                $roomId = 'doc_' . $file['file_id'];
                $filePath = __DIR__ . '/../../uploads/' . $roomId . '.docx';
                
                if (file_exists($filePath)) {
                    if (DocumentModel::saveContent($filePath, $content)) {
                        echo json_encode(['success' => true, 'message' => 'Файл сохранен!']);
                        exit;
                    }
                }
            }
        }
        
        http_response_code(400);
        echo json_encode(['error' => 'Не удалось сохранить файл']);
    }
}