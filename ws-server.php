<?php
require __DIR__ . '/vendor/autoload.php';

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\WebSocket\Editor;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new Editor()
        )
    ),
    8081
);

echo "WebSocket сервер запущен на порту 8081";
$server -> run();
?>