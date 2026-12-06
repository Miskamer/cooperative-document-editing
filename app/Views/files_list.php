<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои документы</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Мои документы</h1>

        <?php if (empty($files)): ?>
            <p class="welcome">У вас пока нет загруженных документов.</p>
        <?php else: ?>
            <ul class="file-list">
                <?php foreach ($files as $file): ?>
                    <li>
                        <a href="/editor?room=doc_<?= $file['file_id'] ?>">
                            <?= htmlspecialchars($file['name']) ?>.<?= htmlspecialchars($file['format']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div class="nav">
            <a href="/upload" class="btn">Загрузить новый документ</a>
            <a href="/main">На главную</a>
        </div>
    </div>
</body>
</html>