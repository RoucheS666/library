<?php
require_once 'db.php';
session_start();

$message = "";

// Обработка отправки рецензии
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $book_id = $_POST['book_id'];
    $text = trim($_POST['review_text']);
    $rating = $_POST['rating'];

    if (!empty($text)) {
        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, book_id, review_text, rating) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $book_id, $text, $rating]);
        $message = "Ваша рецензия отправлена на модерацию!";
    }
}

// Получаем все ОДОБРЕННЫЕ рецензии
$reviews = $pdo->query("SELECT r.*, u.username, b.title as book_title 
                        FROM reviews r 
                        JOIN users u ON r.user_id = u.id 
                        JOIN books b ON r.book_id = b.id 
                        WHERE r.status = 'approved' 
                        ORDER BY r.created_at DESC")->fetchAll();

// Получаем список книг для формы
$books = $pdo->query("SELECT id, title FROM books")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Рецензии — БИБЛИОТЕКА</title>
    <link rel="stylesheet" href="stylish.css?v=<?= time(); ?>">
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
                <span class="user-name">Привет, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                <a href="logout.php" class="btn btn--outline">Выйти</a>
                <?php else: ?>
                <a href="login.php" class="btn btn--outline">Войти</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<main class="container section">
    <h1>Рецензии читателей</h1>
    
    <?php if($message): ?>
        <div class="msg-success"><?= $message ?></div>
    <?php endif; ?>

    <!-- Форма создания рецензии -->
    <?php if(isset($_SESSION['user_id'])): ?>
        <section class="add-review">
            <h3>Оставить свою рецензию</h3>
            <form method="POST" class="review-form">
                <select name="book_id" required>
                    <option value="">Выберите книгу</option>
                    <?php foreach($books as $book): ?>
                        <option value="<?= $book['id'] ?>"><?= htmlspecialchars($book['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="rating" required>
                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4">⭐⭐⭐⭐ (4)</option>
                    <option value="3">⭐⭐⭐ (3)</option>
                    <option value="2">⭐⭐ (2)</option>
                    <option value="1">⭐ (1)</option>
                </select>
                <textarea name="review_text" placeholder="Ваши впечатления о книге..." required></textarea>
                <button type="submit" class="btn btn--primary">Отправить на проверку</button>
            </form>
        </section>
    <?php else: ?>
        <p><a href="login.php">Войдите</a>, чтобы оставить рецензию.</p>
    <?php endif; ?>

    <hr>

    <!-- Список рецензий -->
    <div class="reviews-list">
        <?php if(empty($reviews)): ?>
            <p>Рецензий пока нет. Будьте первым!</p>
        <?php endif; ?>

        <?php foreach($reviews as $rev): ?>
            <div class="review-card">
                <div class="review-card__header">
                    <strong><?= htmlspecialchars($rev['username']) ?></strong> 
                    <span>о книге</span> 
                    <strong>«<?= htmlspecialchars($rev['book_title']) ?>»</strong>
                    <span class="review-rating"><?= str_repeat('⭐', $rev['rating']) ?></span>
                </div>
                <p class="review-text"><?= nl2br(htmlspecialchars($rev['review_text'])) ?></p>
                <small class="review-date"><?= date('d.m.Y', strtotime($rev['created_at'])) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</main>

</body>
</html>