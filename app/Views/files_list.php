<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои документы</title>
</head>
<body>
    <h1>Мои документы</h1>

    <?php if (empty($files)): ?>
        <p>У тебя пока нет загруженных документов.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($files as $file): ?>
                <li>
                    <a href="/editor?room=doc_<?= $file['file_id'] ?>">
                        <?= htmlspecialchars($file['name']) ?>.<?= htmlspecialchars($file['format']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <br>
    <a href="/upload">Загрузить новый документ</a> | 
    <a href="/main">На главную</a>
</body>
</html>