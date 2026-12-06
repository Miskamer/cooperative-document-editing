<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная - Совместный редактор</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Совместный редактор документов</h1>
        
        <?php if (isset($_SESSION['name'])): ?>
            <p class="welcome">Здравствуйте, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>!</p>
            
            <div class="nav">
                <a href="/upload" class="btn">Загрузить документ</a>
                <a href="/files" class="btn">Мои документы</a>
                <a href="/editor?room=test1" class="btn">Быстрый редактор</a>
                <a href="/logout" class="btn">Выйти</a>
            </div>
        <?php else: ?>
            <p class="welcome">Пожалуйста, войдите или зарегистрируйтесь, чтобы начать работу.</p>
            
            <div class="nav">
                <a href="/login" class="btn">Войти</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>