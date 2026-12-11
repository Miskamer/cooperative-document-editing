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
                        <a href="/editor?token=<?= htmlspecialchars($file['access_token'] ?? '') ?>">
                            <?= htmlspecialchars($file['name'] ?? 'Без названия') ?>.<?= htmlspecialchars($file['format'] ?? 'docx') ?>
                        </a>
                        <a href="files/download?id=<?= (int)$file['file_id'] ?>"
                            class="btn-download"
                            title="Скачать файл">Скачать</a>
                        <form method="POST" action="/files/delete" class="delete-form"
                            onsubmit="return confirm('Удалить файл «<?= htmlspecialchars($file['name']) ?>»? Это действие необратимо.');">
                        <input type="hidden" name="id" value="<?= (int)$file['file_id'] ?>">
                        <button type="submit" class="btn-delete">Удалить</button>
                        </form>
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