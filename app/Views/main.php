<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
</head>
<body>
    <h1>Добро пожаловать в Совместный редактор!</h1>
    <?php if (isset($_SESSION['name'])): ?>
        <p>Здравствуйте, <?= htmlspecialchars($_SESSION['name']) ?>!</p>
        <a href="/upload">Загрузить документ</a>
        <a href="/files">Мои документы</a>
        <a href= "/editor?room=test1">Открыть редактор без файла</a>
        <a href="/logout">Выйти</a>
    <?php else: ?>
        <p>Пожалуйста, <a href="/login">войдите</a> или зарегистрируйтесь.</p>
    <?php endif; ?>
</body>
</html>