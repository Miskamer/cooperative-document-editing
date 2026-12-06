<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Загрузка документа</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Загрузка документа</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="docx" accept=".docx" required>
            <button type="submit">Загрузить и редактировать</button>
        </form>

        <div class="nav">
            <a href="/files">Мои документы</a>
            <a href="/main">На главную</a>
        </div>
    </div>
</body>
</html>