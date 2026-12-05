<script>
const ws = new WebSocket('ws://localhost:8081');

const fileId = <?= $fileId ?>;

ws.onopen = function(){
    console.log('Подключено к WebSocket');

    ws.send(JSON.stringify({
        type: 'join',
        room: 'doc_' + fileId
    }));
};

ws.onmessage = function(event) {
    const data = JSON.parse(event.data);

    if (data.type === 'edit'){
        console.log('Получено изменение:', data.text);
    }
};

document.getElementById('editor').addEventListener('input', function(e) {
    ws.send(JSON.stringify({
        type: 'edit',
        room: 'doc_' + fileId,
        text: e.target.value
    }));
});

ws.onerror = function(error){
    console.error('WebSocket ошибка:', error);
}

ws.onclose = function() {
    console.log('Соединение закрыто');
};
</script>