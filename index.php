
<?php
session_start();
require_once 'db.php'; 

// Обработка подписки
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subscribe_email'])) {
    $email = filter_var($_POST['subscribe_email'], FILTER_SANITIZE_EMAIL);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("INSERT INTO subscriptions (email) VALUES (?)");
        $stmt->execute([$email]);
        $message = "Готово! Теперь вы в курсе новинок.";
    }
}

// Загрузка новинок
$new_books = $pdo->query("SELECT * FROM books WHERE is_new = 1 LIMIT 4")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Библиотека — Читайте везде</title>
    <link rel="stylesheet" href="stylish.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container header__inner">
        <div class="header__left">
            <a href="index.php" class="logo">БИБЛИОТЕКА</a>
            <nav class="nav">
                <a href="catalog.php" style="padding-right:20px;">Каталог</a>
                <a href="reviews.php">Рецензии</a>
            </nav>
        </div>
        
        <div class="header__right">
            <form action="/search.php" class="search-form">
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Поиск книг..." class="search-input">
            </form>
           <div class="auth">
    <?php if(isset($_SESSION['username'])): ?>
        <!-- Проверка: если зашел админ, показываем кнопку админ-панели -->
        <?php if($_SESSION['username'] === 'admin'): ?>
            <a href="admin.php" class="btn btn--primary" style="background: #d93025; margin-right: 10px;">Админ-панель</a>
        <?php endif; ?>

        <span class="user-name">Привет, <b><?= htmlspecialchars($_SESSION['username']) ?></b>!</span>
        <a href="logout.php" class="btn btn--outline">Выйти</a>
    <?php else: ?>
        <a href="login.php" class="btn btn--outline">Войти</a>
    <?php endif; ?>
</div>
        </div>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="hero__content">
                <h1>Мир знаний <br>в одном клике</h1>
                <p>Более 50 000 книг: от классики до современных бестселлеров. Читайте онлайн бесплатно.</p>
                <div class="hero__actions">
                    <a href="catalog.php" class="btn btn--primary">Начать чтение</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Категории -->
    <section class="container section">
        <div class="grid-categories">
            <div class="cat-item">Художественная</div>
            <div class="cat-item">Бизнес</div>
            <div class="cat-item">Психология</div>
            <div class="cat-item">Детские</div>
            <div class="cat-item">Наука</div>
            <div class="cat-item">IT</div>
        </div>
    </section>

    <!-- Книга дня -->
    <section class="container section">
        <h2 class="section-title">Книга дня</h2>
        <div class="book-promo">
            <!-- Используем Open Library по ID обложки -->
            <img src="https://covers.openlibrary.org/b/id/12693610-L.jpg" alt="1984" class="book-promo__img">
            <div class="book-promo__info">
                <span class="badge">Выбор редакции</span>
                <h3>1984</h3>
                <p class="author">Джордж Оруэлл</p>
                <p class="desc">Главная антиутопия в истории литературы. История о тотальном контроле, которая остается актуальной спустя десятилетия.</p>
                <button class="btn btn--primary">Читать сейчас</button>
            </div>
        </div>
    </section>

    <!-- Новинки -->
    <section class="container section">
        <div class="section-header">
            <h2 class="section-title">Новинки недели</h2>
            <a href="catalog.php" class="link-more">Смотреть все →</a>
        </div>
        <div class="books-grid">
            <?php foreach($new_books as $book): ?>
            <div class="book-card">
                <div class="book-card__cover">
                    <!-- Подгружаем обложку из базы данных через Open Library API -->
                    <img src="https://covers.openlibrary.org/b/id/<?= $book['image'] ?>-M.jpg" alt="<?= $book['title'] ?>">
                    <div class="book-card__rating">★ <?= $book['rating'] ?></div>
                </div>
                <h4><?= htmlspecialchars($book['title']) ?></h4>
                <p><?= htmlspecialchars($book['author']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Подписка -->
    <section class="subscribe">
        <div class="container">
            <div class="subscribe__box">
                <h2>Будьте в курсе</h2>
                <p>Присылаем подборки лучших книг раз в неделю.</p>
                <form method="POST" class="subscribe-form">
                    <input type="email" name="subscribe_email" placeholder="Email" required>
                    <button type="submit" class="btn btn--primary">Подписаться</button>
                </form>
                <?php if($message) echo "<p class='msg-success'>$message</p>"; ?>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <div class="footer__brand">
            <span class="logo">БИБЛИОТЕКА</span>
            <p>Умная библиотека для тех, кто растет.</p>
        </div>
        <div class="footer__links">
            <a href="#">Правообладателям</a>
            <a href="#">Контакты</a>
            <a href="#">Помощь</a>
        </div>
        <div class="footer__social">

        </div>
    </div>
</footer>

</body>
</html>