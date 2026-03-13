<?php
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    echo json_encode(['success' => false, 'error' => 'Неверный запрос.']);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Только авторизованные пользователи могут ставить лайки.']);
    exit;
}

$postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
if ($postId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Некорректный пост.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM posts WHERE id = ?');
$stmt->execute([$postId]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Пост не найден.']);
    exit;
}

$userId = currentUserId();

$stmt = $pdo->prepare('SELECT id FROM likes WHERE post_id = ? AND user_id = ?');
$stmt->execute([$postId, $userId]);
$like = $stmt->fetch();

if ($like) {
    $stmt = $pdo->prepare('DELETE FROM likes WHERE id = ?');
    $stmt->execute([$like['id']]);
    $liked = false;
} else {
    $stmt = $pdo->prepare('INSERT INTO likes (post_id, user_id, created_at) VALUES (?, ?, NOW())');
    $stmt->execute([$postId, $userId]);
    $liked = true;
}

$countStmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM likes WHERE post_id = ?');
$countStmt->execute([$postId]);
$likes = (int)$countStmt->fetch()['cnt'];

echo json_encode([
    'success' => true,
    'liked' => $liked,
    'likes' => $likes,
]);

