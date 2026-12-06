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
            else {
                $db = Database::getInstance();
                $originalName = pathinfo($file['name'], PATHINFO_FILENAME);

            $stmt = $db->prepare("INSERT INTO files (user_id, name, format) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $_SESSION['user_id'], $originalName, $extension);
            
            if ($stmt->execute()) {
                $fileId = $db->insert_id;
                $fileName = 'doc_' . $fileId . '.docx';
                $uploadPath = __DIR__ . '/../../uploads/' . $fileName;
                
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $stmtAccess = $db->prepare("INSERT INTO file_access (file_id, user_id) VALUES (?, ?)");
                    $stmtAccess->bind_param("ii", $fileId, $_SESSION['user_id']);
                    $stmtAccess->execute();
                
                    header("Location: /editor?room=doc_{$fileId}");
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
            "SELECT f.file_id, f.name, f.format, f.user_id AS owner_id, u.name AS owner_name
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
}