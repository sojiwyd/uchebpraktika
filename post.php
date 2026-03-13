<?php
require_once __DIR__ . '/includes/functions.php';

$postId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($postId <= 0) {
    redirect('index.php');
}

$stmt = $pdo->prepare('
    SELECT p.*, u.name AS author_name,
           (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS likes_count
    FROM posts p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
');
$stmt->execute([$postId]);
$post = $stmt->fetch();

if (!$post) {
    redirect('index.php');
}

$commentsStmt = $pdo->prepare('
    SELECT c.id, c.content, c.created_at, u.name AS author_name
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.post_id = ?
    ORDER BY c.created_at ASC
');
$commentsStmt->execute([$postId]);
$comments = $commentsStmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<article class="card" data-post-id="<?= (int)$post['id'] ?>">
    <h1><?= e($post['title']) ?></h1>
    <div class="post-meta">
        Автор: <?= e($post['author_name']) ?>,
        опубликовано: <?= e($post['created_at']) ?>
    </div>
    <?php if (!empty($post['image_path'])): ?>
        <img src="<?= e($post['image_path']) ?>" alt="" class="post-image">
    <?php endif; ?>
    <div style="margin-top: 10px;">
        <?= nl2br(e($post['content'])) ?>
    </div>
    <div style="margin-top: 10px;">
        <button class="like-btn" id="postLikeBtn" data-post-id="<?= (int)$post['id'] ?>">
            ❤ <span class="like-count"><?= (int)$post['likes_count'] ?></span>
        </button>
    </div>
</article>

<section class="comments">
    <h3>Комментарии</h3>

    <div id="commentsList">
        <?php if (!$comments): ?>
            <p>Пока нет комментариев.</p>
        <?php else: ?>
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <div class="comment-meta">
                        <?= e($comment['author_name']) ?>,
                        <?= e($comment['created_at']) ?>
                    </div>
                    <div><?= nl2br(e($comment['content'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card" style="margin-top: 15px;">
        <?php if (!isLoggedIn()): ?>
            <p>Чтобы оставить комментарий, войдите.</p>
        <?php else: ?>
            <form id="commentForm">
                <div class="form-group">
                    <label for="commentText">Ваш комментарий</label>
                    <textarea id="commentText" name="content"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
                <div id="commentError" class="error" style="display:none;"></div>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

