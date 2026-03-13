<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$stmt = $pdo->query('
    SELECT p.id, p.title, p.created_at, u.name AS author_name
    FROM posts p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
');
$posts = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h2>Управление постами</h2>
    <p>
        <a href="post_edit.php" class="btn btn-primary">Добавить пост</a>
    </p>

    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Автор</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= (int)$post['id'] ?></td>
                <td><?= e($post['title']) ?></td>
                <td><?= e($post['author_name']) ?></td>
                <td><?= e($post['created_at']) ?></td>
                <td>
                    <a href="post_edit.php?id=<?= (int)$post['id'] ?>" class="btn btn-secondary">Редактировать</a>
                    <a href="post_delete.php?id=<?= (int)$post['id'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Удалить пост и все комментарии к нему?');">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p style="margin-top: 20px;">
        <a href="comments.php" class="btn btn-secondary">Комментарии</a>
    </p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

