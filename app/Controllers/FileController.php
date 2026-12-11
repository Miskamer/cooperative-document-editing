<?php
namespace App\Controllers;
use App\Models\Database;

Class FileController {
    public function upload() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['docx'])){
            $file = $_FILES['docx'];

            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($extension !== 'docx') {
                $error = 'Можно загрудать только .docx файлы';
            }
            else if ($file['size'] > 5 * 1024 * 1024) {
                $error = 'Файл слишком большой (макс 5мб)'; 
            }

            else if ($file['size'] === 0) {
                $error = 'Файл пустой';
            }
            else {
                $db = Database::getInstance();
                $originalName = pathinfo($file['name'], PATHINFO_FILENAME);

                $token = bin2hex(random_bytes(16));

                $stmt = $db->prepare("INSERT INTO files (user_id, name, format, access_token) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isss", $_SESSION['user_id'], $originalName, $extension, $token);
                
                if ($stmt->execute()) {
                    $fileId = $db->insert_id;
                    $fileName = 'doc_' . $fileId . '.docx';
                    $uploadPath = __DIR__ . '/../../uploads/' . $fileName;

                    $accessStmt = $db->prepare("INSERT INTO file_access (file_id, user_id) VALUES (?, ?)");
                    $accessStmt->bind_param("ii", $fileId, $_SESSION['user_id']);
                    $accessStmt->execute();
                    
                    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                        
                        header("Location: /editor?token={$token}");
                        exit;
                    } else {
                        $error = 'Ошибка загрузки файла';
                        $db->query("DELETE FROM files WHERE file_id = {$fileId}");
                    }
                } else {
                    $error = 'Ошибка сохранения в БД';
                }
            }
        }

        require_once __DIR__ . '/../Views/upload.php';
    }

    public function myFiles(){
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $db = Database::getInstance();
        $stmt = $db->prepare(
            "SELECT f.file_id, f.name, f.format, f.access_token, f.user_id AS owner_id, u.name AS owner_name
            FROM files f
            JOIN file_access fa ON f.file_id = fa.file_id
            JOIN users u ON f.user_id = u.user_id
            WHERE fa.user_id = ?
            ORDER BY f.file_id DESC"
        );

        $stmt -> bind_param("i", $_SESSION['user_id']);
        $stmt -> execute();
        $files = $stmt -> get_result() -> fetch_all(\MYSQLI_ASSOC);

        require_once __DIR__ . '/../Views/files_list.php';
    }
    public function download() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $fileId = $_GET['id'] ?? '';
        
        if (empty($fileId)) {
            http_response_code(400);
            echo "Не указан ID файла";
            exit;
        }
        
        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT f.name, f.format FROM files f JOIN file_access fa ON f.file_id = fa.file_id WHERE f.file_id = ? AND fa.user_id = ?");
        $stmt->bind_param("ii", $fileId, $_SESSION['user_id']);
        $stmt->execute();
        $file = $stmt->get_result()->fetch_assoc();
        
        if (!$file) {
            http_response_code(404);
            echo "Файл не найден или нет доступа";
            exit;
        }
        
        $filePath = __DIR__ . '/../../uploads/doc_' . $fileId . '.docx';
        
        if (!file_exists($filePath)) {
            http_response_code(404);
            echo "Файл не найден на диске";
            exit;
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $downloadName = $file['name'] . '.' . $file['format'];
        header('Content-Disposition: attachment; filename="' . rawurlencode($downloadName) . '"; filename*=UTF-8\'\'' . rawurlencode($downloadName));
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, must-revalidate');
        
        readfile($filePath);
        exit;
    }
    
    public function delete() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        echo "Метод не разрешён";
        exit;
    }

    $fileId = $_POST['id'] ?? '';

    if (empty($fileId) || !is_numeric($fileId)) {
        http_response_code(400);
        echo "Не указан ID файла";
        exit;
    }

    $fileId = (int)$fileId;
    $db = Database::getInstance();

    $stmt = $db->prepare("SELECT file_id FROM files WHERE file_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $fileId, $_SESSION['user_id']);
    $stmt->execute();
    $file = $stmt->get_result()->fetch_assoc();

    if (!$file) {
        http_response_code(404);
        echo "Файл не найден или нет прав на удаление";
        exit;
    }

    $filePath = __DIR__ . '/../../uploads/doc_' . $fileId . '.docx';

    if (file_exists($filePath) && !@unlink($filePath)) {
        http_response_code(500);
        echo "Не удалось удалить файл с диска";
        exit;
    }

    $stmt = $db->prepare("DELETE FROM file_access WHERE file_id = ?");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();

    $stmt = $db->prepare("DELETE FROM files WHERE file_id = ?");
    $stmt->bind_param("i", $fileId);
    $stmt->execute();

    header("Location: /files");
    exit;
}
}