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
    
    $roomId = $_GET['room'] ?? 'default_room';
    $content = '';
    $fileName = '';
    
    if (strpos($roomId, 'doc_') === 0) {
        $fileId = str_replace('doc_', '', $roomId);
        $db = Database::getInstance();
        
        $stmt = $db->prepare("SELECT name FROM files WHERE file_id = ?");
        $stmt->bind_param("i", $fileId);
        $stmt->execute();
        $file = $stmt->get_result()->fetch_assoc();
        
        if ($file) {
            $fileName = $file['name'];

            $stmtAccess = $db->prepare("SELECT user_id FROM file_access WHERE file_id = ? AND user_id = ?");
            $stmtAccess->bind_param("ii", $fileId, $_SESSION['user_id']);
            $stmtAccess->execute();
                
            if ($stmtAccess->get_result()->num_rows === 0) {
                $stmtAdd = $db->prepare("INSERT INTO file_access (file_id, user_id) VALUES (?, ?)");
                $stmtAdd->bind_param("ii", $fileId, $_SESSION['user_id']);
                $stmtAdd->execute();
            }

            $filePath = __DIR__ . '/../../uploads/' . $roomId . '.docx';
            
            if (file_exists($filePath)) {
                $content = DocumentModel::readContent($filePath);
                
                if (empty(trim($content))) {
                    $content = "// Файл существует, но текст не удалось извлечь.\n\nНачните печатать здесь...";
                }
            } else {
                $content = "// ОШИБКА: Файл не найден на диске: {$filePath}";
            }
        } else {
            $content = "// ОШИБКА: Файл не найден в базе данных (id={$fileId})";
        }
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
        $roomId = $input['room'] ?? '';
        $content = $input['content'] ?? '';
        
        if (strpos($roomId, 'doc_') === 0) {
            $fileId = str_replace('doc_', '', $roomId);
            $db = Database::getInstance();
            
            $stmt = $db->prepare("SELECT file_id FROM file_access WHERE file_id = ? AND user_id = ?");
            $stmt->bind_param("ii", $fileId, $_SESSION['user_id']);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows > 0) {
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