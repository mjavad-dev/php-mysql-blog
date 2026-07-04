<?php
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    http_response_code(400);
    die('درخواست نامعتبر');
}

// دریافت دسته‌بندی
$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    http_response_code(404);
    die('دسته‌بندی یافت نشد');
}

// دریافت پست‌های این دسته
$stmt = $pdo->prepare("
    SELECT * FROM posts
    WHERE category_id = ? AND status = 'published'
    ORDER BY created_at DESC
");
$stmt->execute([$category['id']]);
$posts = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<h1 style="margin-bottom:8px;">دسته‌بندی: <?= htmlspecialchars($category['name']) ?></h1>
<p style="color:#888;margin-bottom:25px;"><?= count($posts) ?> پست در این دسته</p>

<?php if (!empty($posts)): ?>
<div class="posts-grid">
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <?php if (!empty($post['image'])): ?>
                <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
            <?php else: ?>
                <img src="" alt="" style="background:#dfe6e9;height:180px;">
            <?php endif; ?>
            <div class="post-card-body">
                <h2><a href="post.php?slug=<?= urlencode($post['slug']) ?>">
                    <?= htmlspecialchars($post['title']) ?>
                </a></h2>
                <span class="category"><?= htmlspecialchars($category['name']) ?></span>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php else: ?>
    <p>هنوز پستی در این دسته منتشر نشده است.</p>
<?php endif; ?>

<p style="margin-top:20px;"><a href="index.php">&rarr; بازگشت به خانه</a></p>

<?php require_once 'includes/footer.php'; ?>
