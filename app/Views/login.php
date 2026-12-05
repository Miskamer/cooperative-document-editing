<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход / Регистрация</title>
</head>
<body>
    <h1>Вход и регистрация</h1>
    
    <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

    <h2>Вход</h2>
    <form method="POST" action="/login">
        <input type="hidden" name="action" value="login">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Пароль" required><br>
        <button type="submit">Войти</button>
    </form>

    <h2>Регистрация</h2>
    <form method="POST" action="/login">
        <input type="hidden" name="action" value="register">
        <input type="text" name="name" placeholder="Имя" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Пароль" required><br>
        <button type="submit">Зарегистрироваться</button>
    </form>
</body>
</html>