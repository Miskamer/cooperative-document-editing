<?php
namespace App\WebSocket;;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class Editor implements MessageComponentInterface{
    protected \WeakMap $clients;
    private $rooms = [];

    public function __construct(){
        $this -> clients = new \WeakMap();
    }

    public function onOpen(ConnectionInterface $conn) {
        $this -> clients[$conn] = [
            'id' => $conn -> resourceId,
            'rooms' => []
        ];
        echo "Новое соединение ({$conn -> resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg){
        $data = json_decode($msg, true);

        if (!isset($data['room']) || !isset($data['type'])) {
            return;
        }

        $room = $data['room'];

        if ($data['type'] === 'join') {
            if (!isset($this->rooms[$room])) {
                $this->rooms[$room] = [];
            }
            $this->rooms[$room][$from->resourceId] = $from;

            $clientData = $this -> clients[$from];
            $clientData['rooms'][] = $room;
            $this -> clients[$from] = $clientData;

            echo "Пользователь {$from -> resourceId} присоединился к комнате {$room}\n";
            return;
        }

        if (isset($this -> rooms[$room])) {
            foreach ($this -> rooms[$room] as $client) {
                if ($client !== $from){
                    $client -> send($msg);
                }
            }
        }
    }

    public function onClose(ConnectionInterface $conn){
        foreach ($this -> rooms as $room => $clients){
            unset($this -> rooms[$room][$conn -> resourceId]);
            if (empty($this -> rooms[$room])) {
                unset($this -> rooms[$room]);
            }
        }

        unset($this -> clients[$conn]);

        echo "Соединение {$conn -> resourceId} закрыто\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e){
        echo "Ошибка: {$e -> getMessage()}\n";
        $conn -> close();
    }
}
?>