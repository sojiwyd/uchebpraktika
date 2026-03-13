<?php
require_once __DIR__ . '/includes/functions.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 5;
$offset = ($page - 1) * $perPage;

$totalStmt = $pdo->query('SELECT COUNT(*) AS cnt FROM posts');
$total = (int)$totalStmt->fetch()['cnt'];
$pages = $total > 0 ? (int)ceil($total / $perPage) : 1;

$stmt = $pdo->prepare('
    SELECT p.id, p.title, p.content, p.image_path, p.created_at,
           u.name AS author_name,
           (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS likes_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
    LIMIT :limit OFFSET :offset
');
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<?php if (!$posts): ?>
    <div class="card">
        <p>Пока нет постов.</p>
    </div>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
    <article class="card">
        <h2><a href="post.php?id=<?= (int)$post['id'] ?>"><?= e($post['title']) ?></a></h2>
        <div class="post-meta">
            Автор: <?= e($post['author_name']) ?>,
            опубликовано: <?= e($post['created_at']) ?>
        </div>
        <?php if (!empty($post['image_path'])): ?>
            <img src="<?= e($post['image_path']) ?>" alt="" class="post-image">
        <?php endif; ?>
        <p>
            <?= nl2br(e(mb_substr($post['content'], 0, 350))) ?>
            <?php if (mb_strlen($post['content']) > 350): ?>...<?php endif; ?>
        </p>
        <div style="margin-top: 10px; display: flex; gap: 10px; align-items: center;">
            <button class="like-btn"
                    data-post-id="<?= (int)$post['id'] ?>">
                ❤ <span class="like-count"><?= (int)$post['likes_count'] ?></span>
            </button>
            <a href="post.php?id=<?= (int)$post['id'] ?>" class="btn btn-secondary">Читать далее</a>
        </div>
    </article>
<?php endforeach; ?>

<?php if ($pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>">« Предыдущая</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php if ($i === $page): ?>
                <span class="active"><?= $i ?></span>
            <?php else: ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $pages): ?>
            <a href="?page=<?= $page + 1 ?>">Следующая »</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

