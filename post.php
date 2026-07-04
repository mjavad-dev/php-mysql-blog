<?php
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    http_response_code(400);
    die('درخواست نامعتبر');
}

// دریافت پست با prepared statement
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.slug = ? AND p.status = 'published'
");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    die('پست یافت نشد');
}

// افزایش بازدید
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

require_once 'includes/header.php';
?>

<article class="single-post">
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <div class="meta">
        <?php if (!empty($post['category_name'])): ?>
            <span>
                <a href="category.php?slug=<?= urlencode($post['category_slug']) ?>" class="category">
                    <?= htmlspecialchars($post['category_name']) ?>
                </a>
            </span>
        <?php endif; ?>
        <span><?= (int)$post['views'] ?> بازدید</span>
        <span><?= htmlspecialchars($post['created_at']) ?></span>
    </div>
    <?php if (!empty($post['image'])): ?>
        <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" style="max-width:100%;border-radius:8px;margin-bottom:20px;">
    <?php endif; ?>
    <div class="content">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>
</article>

<p style="margin-top:20px;"><a href="index.php">&rarr; بازگشت به خانه</a></p>

<?php require_once 'includes/footer.php'; ?>
