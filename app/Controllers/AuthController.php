<?php
namespace App\Controllers;
use App\Models\Database;

class AuthController{
    public function login(){
        $db = Database::getInstance();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $action = $_POST['action'] ?? '';

            if ($action === 'register') {
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($name && $email && $password) {
                    $stmt = $db -> prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt -> bind_param("sss", $name, $email, $hashedPassword);

                    if ($stmt -> execute()) {
                        $_SESSION['user_id'] = $db -> insert_id;
                        $_SESSION['name'] = $name;
                        header('Location: /main');
                        exit;
                    } else {
                        $error = "Ошибка регистрации (возможно, email занят)";
                    }
                } else {
                    $error = 'Заполните все поля';
                }
            }
            elseif ($action === 'login') {
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                
                $stmt = $db -> prepare("SELECT user_id, name, password FROM users WHERE email = ?");
                $stmt -> bind_param('s', $email);
                $stmt -> execute();
                $result = $stmt -> get_result();

                if ($user = $result -> fetch_assoc()) {
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['name'] = $user['name'];
                        header('Location: /main');
                        exit;
                    } else {
                        $error = "Неверный пароль";
                    }
                } else {
                    $error = 'Пользователь не найден';
                }
            }
        }
        
        require_once __DIR__ . '/../views/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
?>