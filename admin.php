<?php
require_once 'db.php';
session_start();

// ЗАЩИТА: Только для админа
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = "";

// 1. ОБРАБОТКА ДОБАВЛЕНИЯ КНИГИ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_book'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $image_id = trim($_POST['image_id']);
    $rating = $_POST['rating'];
    $description = trim($_POST['description']);

    if (!empty($title) && !empty($author) && !empty($image_id)) {
        // Запрос: is_new по умолчанию ставим 1
        $stmt = $pdo->prepare("INSERT INTO books (title, author, image, description, rating, is_new) VALUES (?, ?, ?, ?, ?, 1)");
        if ($stmt->execute([$title, $author, $image_id, $description, $rating])) {
            $message = "Книга успешно добавлена в каталог!";
        } else {
            $message = "Ошибка при добавлении книги.";
        }
    }
}

// 2. ОБРАБОТКА МОДЕРАЦИИ РЕЦЕНЗИЙ
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'approve') {
        $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?")->execute([$id]);
    } elseif ($_GET['action'] == 'reject') {
        $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?")->execute([$id]);
    }
    header("Location: admin.php");
    exit;
}

// Получаем список рецензий для модерации
$pending = $pdo->query("SELECT r.*, u.username, b.title as book_title 
                        FROM reviews r 
                        JOIN users u ON r.user_id = u.id 
                        JOIN books b ON r.book_id = b.id 
                        WHERE r.status = 'pending' 
                        ORDER BY r.created_at ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель — Управление</title>
    <link rel="stylesheet" href="stylish.css?v=<?= time(); ?>">
    <style>
        .admin-sections { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px; }
        .admin-card { background: #fff; padding: 30px; border-radius: 20px; box-shadow: var(--shadow); }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        .form-group label { font-size: 14px; font-weight: 600; margin-bottom: 5px; color: var(--text-muted); }
        .form-group input, .form-group textarea, .form-group select { 
            padding: 10px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; 
        }
        .admin-table-full { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        .admin-table-full th, .admin-table-full td { padding: 10px; border-bottom: 1px solid var(--border); text-align: left; }
    </style>
</head>
<body class="admin-page">

<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">БИБЛИОТЕКА <span style="color:red">ADMIN</span></a>
        <div class="header__right">
            <span class="user-name">Панель управления</span>
            <a href="logout.php" class="btn btn--outline">Выйти</a>
        </div>
    </div>
</header>

<main class="container section">
    <?php if($message): ?>
        <div class="msg-success"><?= $message ?></div>
    <?php endif; ?>

    <div class="admin-sections">
        
        <!-- ЛЕВАЯ КОЛОНКА: Добавление книги -->
        <section class="admin-card">
            <h3>Добавить новую книгу</h3>
            <p style="font-size: 13px; color: gray; margin-bottom: 20px;">
                ID картинки можно найти на OpenLibrary.org (например, 12818862)
            </p>
            
            <form method="POST">
                <div class="form-group">
                    <label>Название книги</label>
                    <input type="text" name="title" placeholder="Например: 1984" required>
                </div>
                
                <div class="form-group">
                    <label>Автор</label>
                    <input type="text" name="author" placeholder="Джордж Оруэлл" required>
                </div>

                <div class="form-group">
                    <label>ID обложки (OpenLibrary)</label>
                    <input type="text" name="image_id" placeholder="8225266" required>
                </div>

                <div class="form-group">
                    <label>Рейтинг (от 1.0 до 5.0)</label>
                    <input type="number" step="0.1" name="rating" min="1" max="5" value="5.0">
                </div>

                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description" rows="4" placeholder="Краткая аннотация..."></textarea>
                </div>

                <button type="submit" name="add_book" class="btn btn--primary" style="width: 100%;">Опубликовать книгу</button>
            </form>
        </section>

        <!-- ПРАВАЯ КОЛОНКА: Модерация рецензий -->
        <section class="admin-card">
            <h3>Модерация рецензий (<?= count($pending) ?>)</h3>
            
            <?php if(empty($pending)): ?>
                <p style="margin-top: 20px; color: gray;">Нет новых рецензий для проверки.</p>
            <?php else: ?>
                <table class="admin-table-full">
                    <thead>
                        <tr>
                            <th>Книга</th>
                            <th>Текст</th>
                            <th>Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pending as $rev): ?>
                            <tr>
                                <td><b><?= htmlspecialchars($rev['book_title']) ?></b><br><small><?= htmlspecialchars($rev['username']) ?></small></td>
                                <td><div style="max-height: 60px; overflow: hidden;"><?= htmlspecialchars($rev['review_text']) ?></div></td>
                                <td>
                                    <a href="admin.php?action=approve&id=<?= $rev['id'] ?>" style="color: green; text-decoration: none; font-weight: bold;">✔</a>
                                    &nbsp;
                                    <a href="admin.php?action=reject&id=<?= $rev['id'] ?>" style="color: red; text-decoration: none; font-weight: bold;">✖</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

    </div>
</main>

</body>
</html>