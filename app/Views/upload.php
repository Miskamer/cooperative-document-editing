<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Загрузка документа</title>
</head>
<body>
    <h1>Загрузить .docx файл</h1>
    
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="docx" accept=".docx" required>
        <button type="submit">Загрузить и редактировать</button>
    </form>

    <br>
    <a href="/files">Мои документы</a> | 
    <a href="/main">На главную</a>
</body>
</html>