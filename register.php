<?php
require_once 'db.php';
session_start();

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Пароли не совпадают!";
    } else {
        // Проверяем, существует ли пользователь
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $error = "Пользователь с таким Email или Логином уже существует.";
        } else {
            // Мы просто передаем чистую переменную $password в запрос
            $stmt = $pdo->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$email, $username, $password])) { 
            header("Location: login.php?success=1");
        exit;
}
             else {
                $error = "Ошибка при регистрации.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — БИБЛИОТЕКА</title>
    <link rel="stylesheet" href="stylish.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <a href="index.php" class="logo">БИБЛИОТЕКА</a>
        <h2>Создать аккаунт</h2>
        
        <?php if($error): ?>
            <div class="msg-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Электронная почта" required>
            <input type="text" name="username" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <input type="password" name="confirm_password" placeholder="Подтвердите пароль" required>
            <button type="submit" class="btn btn--primary">Зарегистрироваться</button>
        </form>

        <p class="auth-footer">Есть аккаунт? <a href="login.php">Авторизируйтесь</a></p>
    </div>
</body>
</html>