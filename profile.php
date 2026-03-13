<?php
require_once __DIR__ . '/includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = currentUserId();

$stmt = $pdo->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    redirect('login.php');
}

$postsStmt = $pdo->prepare('
    SELECT id, title, created_at
    FROM posts
    WHERE user_id = ?
    ORDER BY created_at DESC
');
$postsStmt->execute([$userId]);
$posts = $postsStmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Профиль пользователя</h2>

    <p><strong>Имя:</strong> <?= e($user['name']) ?></p>
    <p><strong>Email:</strong> <?= e($user['email']) ?></p>
    <p><strong>Роль:</strong> <?= e($user['role']) ?></p>
    <p><strong>Регистрация:</strong> <?= e($user['created_at']) ?></p>
</div>

<div class="card">
    <h3>Мои посты</h3>
    <?php if (!$posts): ?>
        <p>Вы ещё не публиковали посты.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($posts as $post): ?>
                <li>
                    <a href="post.php?id=<?= (int)$post['id'] ?>">
                        <?= e($post['title']) ?>
                    </a>
                    <span style="font-size: 12px; color: #6b7280;">
                        (<?= e($post['created_at']) ?>)
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

