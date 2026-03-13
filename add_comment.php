<?php
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    echo json_encode(['success' => false, 'error' => 'Неверный запрос.']);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Необходимо войти в систему.']);
    exit;
}

$postId = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$content = trim($_POST['content'] ?? '');

if ($postId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Некорректный пост.']);
    exit;
}

if ($content === '') {
    echo json_encode(['success' => false, 'error' => 'Комментарий не может быть пустым.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM posts WHERE id = ?');
$stmt->execute([$postId]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Пост не найден.']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())');
$stmt->execute([$postId, currentUserId(), $content]);

$commentId = $pdo->lastInsertId();

$stmt = $pdo->prepare('
    SELECT c.id, c.content, c.created_at, u.name AS author_name
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.id = ?
');
$stmt->execute([$commentId]);
$comment = $stmt->fetch();

echo json_encode([
    'success' => true,
    'comment' => [
        'id' => (int)$comment['id'],
        'author' => $comment['author_name'],
        'created_at' => $comment['created_at'],
        'content_html' => nl2br(e($comment['content'])),
    ],
]);

