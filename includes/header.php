<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Многопользовательский блог</title>
    <?php
    // базовый путь до проекта (если папка называется не blog, поменяйте здесь)
    $basePath = '/blog';
    ?>
    <link rel="stylesheet" href="<?= $basePath ?>/style.css">
    <script src="<?= $basePath ?>/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            <a href="<?= $basePath ?>/index.php">Блог</a>
        </div>
        <nav class="main-nav" id="mainNav">
            <a href="<?= $basePath ?>/index.php">Главная</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="<?= $basePath ?>/profile.php" class="nav-username">
                    Привет, <?= htmlspecialchars($_SESSION['name'] ?? 'Гость', ENT_QUOTES, 'UTF-8') ?>
                </a>
                <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="<?= $basePath ?>/admin/posts.php">Админка</a>
                <?php endif; ?>
                <a href="<?= $basePath ?>/logout.php">Выйти</a>
            <?php else: ?>
                <a href="<?= $basePath ?>/register.php">Регистрация</a>
                <a href="<?= $basePath ?>/login.php">Вход</a>
            <?php endif; ?>
        </nav>
        <button class="nav-toggle" id="navToggle">☰</button>
    </div>
</header>
<main class="site-main container">

