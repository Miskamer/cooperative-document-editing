<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактор: <?= htmlspecialchars($fileName ?: $roomId) ?></title>
    <style>
        #editor { width: 100%; min-height: 400px; font-family: Arial, sans-serif; padding: 10px; border: 1px solid #ccc; }
        #log { background: #f0f0f0; padding: 10px; border: 1px solid #ccc; height: 150px; overflow-y: scroll; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Совместный редактор: <?= htmlspecialchars($fileName ?: $roomId) ?></h1>

    <textarea id="editor" rows="10" cols="50" placeholder="Начните печатать здесь..."></textarea>
    <br><br>
    <button onclick="saveDocument()">💾 Сохранить в .docx</button>

    <h3>Лог событий WebSocket:</h3>
    <div id="log"></div>

    <br>
    <a href="/files">Мои документы</a>
    <a href="/main">На главную</a>

    <script>
        const ws = new WebSocket('ws://localhost:8081');
        const logDiv = document.getElementById('log');
        const editor = document.getElementById('editor');
        const roomId = '<?= htmlspecialchars($roomId) ?>';

        function log(message) {
            logDiv.innerHTML += `<p>${message}</p>`;
            logDiv.scrollTop = logDiv.scrollHeight;
        }

        ws.onopen = function() {
            log('Соединение с WebSocket установлено!');

            const joinMessage = JSON.stringify({
                type: 'join',
                room: roomId
            });
            ws.send(joinMessage);
            log('Отправлено: join в комнату ' + roomId);
        };

        ws.onmessage = function(event) {
            log('Получено от сервера: ' + event.data);
        };

        editor.addEventListener('input', function() {
            const message = JSON.stringify({
                type: 'text',
                room: roomId,
                content: editor.value
            });
            ws.send(message);
        });

        ws.onclose = function() {
            log('Соединение закрыто');
        };
    </script>
</body>
</html>