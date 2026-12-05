<?php
namespace App\Controllers;
use App\Models\Database;
use PhpOffice\PhpWord\IOFactory;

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

            $stmt = $db -> prepare("SELECT name FROM files WHERE file_id = ? AND user_id = ?");
            $stmt -> bind_param("ii", $fileId, $_SESSION['user_id']);
            $stmt -> execute();
            $file = $stmt -> get_result() -> fetch_assoc();

            if ($file) {
                $fileName = $file['name'];
                $filePath = __DIR__ . '/../../uploads/' . $roomId . 'docx';

                if (file_exists($filePath)) {
                    $phpWord = IOFactory::load($filePath);
                    foreach ($phpWord -> getSections() as $section) {
                        foreach ($section -> getElements() as $element) {
                            if (method_exists($element, 'getText')) {
                                $content .= $element -> getText() . "\n";
                            }
                        }
                    }
                }
            }
        }
        
        require_once __DIR__ . '/../Views/editor.php';
    }
}