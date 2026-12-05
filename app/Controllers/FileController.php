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
                $newName = uniqid('doc_') . 'docx';
                $uploadPath = __DIR__ . '/../../uploads/' . $newName;

                if(move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $db = Database::getInstance();
                    $stmt = $db -> prepare("INSERT INTO files (user_id, name, format) VALUES (?, ?, ?)");
                    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
                    $stmt -> bind_param("iss", $_SESSION['user_id'], $originalName, $extension);

                    if ($stmt -> execute()) {
                        $fileId = $db -> insert_id;
                        header("Location: /editor?room=doc_{$fileId}");
                        exit;
                    } else {
                        $error = 'Ошибка сохранения в БД';
                        unlink($uploadPath);
                    }
                } else {
                    $error = 'Ошибка загрузки файла';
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
        $stmt = $db -> prepare("SELECT file_id, name, format FROM files WHERE user_id = ? ORDER BY file_id DESC");
        $stmt -> bind_param("i", $_SESSION['user_id']);
        $stmt -> execute();
        $files = $stmt -> get_result() -> fetch_all(\MYSQLI_ASSOC);

        require_once __DIR__ . '/../Views/files_list.php';
    }
}