<?php

namespace App\Models;

class Database{
    private static ?Database $instance = null;
    private $conn;
    private function __construct() {
        $host = 'db';
        $username = 'app_user';
        $password = 'app_password';
        $database = 'appDB';

        $this -> conn = new \mysqli($host, $username, $password, $database);

        if ($this -> conn -> connect_error) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            die(json_encode([
                'error' => 'Ошибка подключения к базе данных: ' . $this -> conn -> connect_error
            ], JSON_UNESCAPED_UNICODE));
        }

        $this -> conn -> set_charset('utf8mb4');
    }

    public static function getInstance() {
        if (self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance -> conn;
    }
}





?>