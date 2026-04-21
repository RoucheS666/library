<?php
require_once 'db.php';
session_start();

// Получаем все книги из базы данных
$stmt = $pdo->query("SELECT * FROM books ORDER BY title ASC");
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог книг — БИБЛИОТЕКА</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="stylish.css?v=<?= time(); ?>">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <div class="header__left">
            <a href="index.php" class="logo">БИБЛИОТЕКА</a>
            <nav class="nav">
                <a href="catalog.php" style="color: #000; font-weight: 700; padding-right:20px; ">Каталог</a>
                <a href="reviews.php">Рецензии</a>
            </nav>
        </div>
        
        <div class="header__right">
            <form action="#" class="search-form">
                <input type="text" placeholder="Поиск книг..." class="search-input">
            </form>
            <div class="auth">
                <?php if(isset($_SESSION['username'])): ?>
                    <span class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="btn btn--outline">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn--outline">Войти</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<main class="container section">
    <div class="section-header">
        <h1 class="section-title">Все книги</h1>
        <div class="catalog-info">Всего книг: <?= count($books) ?></div>
    </div>

    <!-- Сетка книг -->
    <div class="books-grid">
        <?php foreach($books as $book): ?>
        <div class="book-card">
            <div class="book-card__cover">
                <!-- API Open Library (M - средний размер) -->
                <img src="https://covers.openlibrary.org/b/id/<?= $book['image'] ?>-M.jpg" alt="<?= htmlspecialchars($book['title']) ?>">
                <div class="book-card__rating">★ <?= $book['rating'] ?></div>
                <?php if($book['is_new']): ?>
                    <div class="book-card__new-label">New</div>
                <?php endif; ?>
            </div>
            <h4><?= htmlspecialchars($book['title']) ?></h4>
            <p><?= htmlspecialchars($book['author']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <div class="footer__brand">
            <span class="logo">БИБЛИОТЕКА</span>
            <p>Ваша электронная библиотека.</p>
        </div>
        <div class="footer__links">
            <a href="#">О проекте</a>
            <a href="#">Контакты</a>
            <a href="#">Помощь</a>
        </div>
    </div>
</footer>

</body>
</html>