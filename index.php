<?php
require_once 'config/database.php';

$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

// تعداد کل پست‌ها
$total = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$totalPages = ceil($total / $perPage);

// دریافت پست‌های منتشرشده با صفحه‌بندی
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<form class="search-form" method="GET" action="search.php">
    <input type="text" name="q" placeholder="جستجو در پست‌ها...">
    <button type="submit">جستجو</button>
</form>

<?php if (empty($posts)): ?>
    <p>هنوز پستی منتشر نشده است.</p>
<?php else: ?>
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

<?php if ($totalPages > 1): ?>
<nav class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
