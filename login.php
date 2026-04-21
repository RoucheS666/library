<?php
require_once 'db.php';
session_start();

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Неверный логин или пароль.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — БИБЛИОТЕКА</title>
    <link rel="stylesheet" href="stylish.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <a href="index.php" class="logo">БИБЛИОТЕКА</a>
        <h2>Войти в библиотеку</h2>

        <?php if(isset($_GET['success'])): ?>
            <div class="msg-success">Регистрация успешна! Войдите.</div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="msg-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit" class="btn btn--primary">Войти</button>
        </form>

        <p class="auth-footer">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
    </div>
</body>
</html>