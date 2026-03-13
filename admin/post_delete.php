<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM comments WHERE post_id = ?');
    $stmt->execute([$id]);

    $stmt = $pdo->prepare('DELETE FROM likes WHERE post_id = ?');
    $stmt->execute([$id]);

    $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
    $stmt->execute([$id]);
}

redirect('posts.php');

