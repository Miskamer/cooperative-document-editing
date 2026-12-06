<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактор: <?= htmlspecialchars($fileName ?: $roomId) ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Редактор: <?= htmlspecialchars($fileName ?: $roomId) ?></h1>
        
        <textarea id="editor" placeholder="Начни печатать здесь..."><?= htmlspecialchars($content) ?></textarea>
        
        <div style="text-align: center; margin: 20px 0;">
            <button onclick="saveDocument()">Сохранить в .docx</button>
            <button onclick="copyLink()">Скопировать ссылку для совместного редактирования</button>
        </div>
        
        <h3>Лог событий WebSocket:</h3>
        <div id="log"></div>

        <div class="nav">
            <a href="/files">Мои документы</a>
            <a href="/main">На главную</a>
        </div>
    </div>

    <script>
        const ws = new WebSocket('ws://localhost:8081');
        const logDiv = document.getElementById('log');
        const editor = document.getElementById('editor');
        const roomId = '<?= htmlspecialchars($roomId) ?>';
        let isRemoteUpdate = false;

        function log(message) {
            logDiv.innerHTML += `<p>${message}</p>`;
            logDiv.scrollTop = logDiv.scrollHeight;
        }

        ws.onopen = function() {
            log('Соединение с WebSocket установлено');
            ws.send(JSON.stringify({ type: 'join', room: roomId }));
        };

        ws.onmessage = function(event) {
            const data = JSON.parse(event.data);
            if (data.type === 'text') {
                const cursorPos = editor.selectionStart;
                
                isRemoteUpdate = true;
                editor.value = data.content;
                if (cursorPos <= data.content.length) {
                    editor.setSelectionRange(cursorPos, cursorPos);
                }
                
                log('Получено обновление от другого пользователя');
                setTimeout(() => { isRemoteUpdate = false; }, 50);
            }
        };

        editor.addEventListener('input', function() {
            if (!isRemoteUpdate) {
                ws.send(JSON.stringify({ type: 'text', room: roomId, content: editor.value }));
            }
        });

        function saveDocument() {
            const btn = document.querySelector('button[onclick="saveDocument()"]');
            btn.textContent = 'Сохранение...';
            btn.disabled = true;

            fetch('/editor/save', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ room: roomId, content: editor.value })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    log('Файл успешно сохранен на сервере!');
                    btn.textContent = 'Сохранено!';
                } else {
                    log('Ошибка сохранения: ' + data.error);
                    btn.textContent = 'Сохранить в .docx';
                }
            })
            .catch(err => {
                log('Ошибка сети: ' + err);
                btn.textContent = 'Сохранить в .docx';
            })
            .finally(() => {
                setTimeout(() => {
                    btn.disabled = false;
                    if(btn.textContent === 'Сохранено!') btn.textContent = 'Сохранить в .docx';
                }, 2000);
            });
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                log('Ссылка скопирована! Отправьте её другим пользователям для совместного редактирования.');
            }).catch(() => {
                log('Не удалось скопировать ссылку');
            });
        }

        ws.onclose = function() { log('Соединение закрыто'); };
    </script>
</body>
</html>