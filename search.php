<?php
require_once 'config/database.php';

$query = trim($_GET['q'] ?? '');
$posts = [];

if (!empty($query)) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'published'
          AND (p.title LIKE ? OR p.content LIKE ?)
        ORDER BY p.created_at DESC
    ");

    $searchTerm = '%' . $query . '%';
    $stmt->execute([$searchTerm, $searchTerm]);
    $posts = $stmt->fetchAll();
}

require_once 'includes/header.php';
?>

<form class="search-form" method="GET" action="search.php">
    <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="جستجو...">
    <button type="submit">جستجو</button>
</form>

<?php if (!empty($query)): ?>
    <p style="margin-bottom:20px;"><?= count($posts) ?> نتیجه برای «<?= htmlspecialchars($query) ?>»</p>
<?php endif; ?>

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
                <?php if (!empty($post['category_name'])): ?>
                    <a href="category.php?slug=<?= urlencode($post['category_slug']) ?>" class="category">
                        <?= htmlspecialchars($post['category_name']) ?>
                    </a>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php elseif (!empty($query)): ?>
    <p>نتیجه‌ای یافت نشد.</p>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
