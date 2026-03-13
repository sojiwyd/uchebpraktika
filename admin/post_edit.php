<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;
$errors = [];
$title = '';
$content = '';
$imagePath = '';

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if (!$post) {
        redirect('posts.php');
    }
    $title = $post['title'];
    $content = $post['content'];
    $imagePath = $post['image_path'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '') {
        $errors[] = 'Введите заголовок.';
    }
    if ($content === '') {
        $errors[] = 'Введите текст поста.';
    }

    $uploadPath = $imagePath;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = 'post_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        $target = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $uploadPath = 'uploads/' . $filename;
        } else {
            $errors[] = 'Не удалось загрузить файл.';
        }
    }

    if (!$errors) {
        if ($isEdit) {
            $stmt = $pdo->prepare('UPDATE posts SET title = ?, content = ?, image_path = ? WHERE id = ?');
            $stmt->execute([$title, $content, $uploadPath, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO posts (user_id, title, content, image_path, created_at) VALUES (?, ?, ?, ?, NOW())');
            $stmt->execute([currentUserId(), $title, $content, $uploadPath]);
        }
        redirect('posts.php');
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h2><?= $isEdit ? 'Редактирование поста' : 'Добавление поста' ?></h2>

    <?php if ($errors): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" name="title" id="title" value="<?= e($title) ?>">
        </div>
        <div class="form-group">
            <label for="content">Текст</label>
            <textarea name="content" id="content"><?= e($content) ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Картинка</label>
            <input type="file" name="image" id="image">
            <?php if ($imagePath): ?>
                <div style="margin-top:5px;">
                    Текущее изображение: <br>
                    <img src="../<?= e($imagePath) ?>" alt="" style="max-width:200px;">
                </div>
            <?php endif; ?>
        </div>
        <button class="btn btn-primary" type="submit">Сохранить</button>
        <a href="posts.php" class="btn btn-secondary">Отмена</a>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

