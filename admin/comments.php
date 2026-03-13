<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    redirect('../index.php');
}

if (isset($_GET['delete'])) {
    $commentId = (int)$_GET['delete'];
    if ($commentId > 0) {
        $stmt = $pdo->prepare('DELETE FROM comments WHERE id = ?');
        $stmt->execute([$commentId]);
    }
    redirect('comments.php');
}

$stmt = $pdo->query('
    SELECT c.id, c.content, c.created_at,
           u.name AS user_name,
           p.title AS post_title
    FROM comments c
    JOIN users u ON c.user_id = u.id
    JOIN posts p ON c.post_id = p.id
    ORDER BY c.created_at DESC
    LIMIT 50
');
$comments = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h2>Последние комментарии</h2>

    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Пост</th>
            <th>Пользователь</th>
            <th>Текст</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($comments as $c): ?>
            <tr>
                <td><?= (int)$c['id'] ?></td>
                <td><?= e($c['post_title']) ?></td>
                <td><?= e($c['user_name']) ?></td>
                <td><?= e(mb_substr($c['content'], 0, 80)) ?><?= mb_strlen($c['content']) > 80 ? '...' : '' ?></td>
                <td><?= e($c['created_at']) ?></td>
                <td>
                    <a href="comments.php?delete=<?= (int)$c['id'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Удалить комментарий?');">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p style="margin-top: 15px;">
        <a href="posts.php" class="btn btn-secondary">К постам</a>
    </p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

