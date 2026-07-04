<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت — پست‌ها</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, Arial, sans-serif; background: #f0f2f5; color: #333; }
        header { background: #2c3e50; color: #fff; padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; }
        header a { color: #fff; text-decoration: none; font-size: 1.3rem; font-weight: bold; }
        nav a { color: #ecf0f1; text-decoration: none; margin-right: 20px; font-size: 0.95rem; }
        nav a:hover { color: #3498db; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .btn { display: inline-block; padding: 8px 18px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 5px; font-size: 0.9rem; }
        .btn:hover { background: #3498db; }
        .btn.green { background: #27ae60; }
        .btn.green:hover { background: #2ecc71; }
        .btn.red { background: #e74c3c; }
        .btn.red:hover { background: #c0392b; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-top: 20px; }
        th, td { padding: 12px 16px; text-align: right; border-bottom: 1px solid #eee; }
        th { background: #2c3e50; color: #fff; font-weight: normal; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9f9f9; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 0.8rem; }
        .badge.published { background: #d4edda; color: #155724; }
        .badge.draft { background: #fff3cd; color: #856404; }
        .message { padding: 12px 18px; border-radius: 6px; margin-bottom: 20px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        h2 { margin-bottom: 5px; }
    </style>
</head>
<body>
<header>
    <a href="index.php">پنل مدیریت</a>
    <nav>
        <a href="posts.php">پست‌ها</a>
        <a href="create-post.php">+ پست جدید</a>
        <a href="../index.php">مشاهده وبلاگ</a>
    </nav>
</header>
<div class="container">

<?php
require_once '../config/database.php';

// دریافت همه پست‌ها
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
");
$posts = $stmt->fetchAll();

$messages = [
    'created' => 'پست با موفقیت ایجاد شد.',
    'updated' => 'پست با موفقیت به‌روزرسانی شد.',
    'deleted' => 'پست با موفقیت حذف شد.',
];
$msg = $_GET['message'] ?? '';
if (isset($messages[$msg])) {
    echo '<div class="message success">' . htmlspecialchars($messages[$msg]) . '</div>';
}
?>

<h2>مدیریت پست‌ها</h2>
<p style="color:#888;margin-bottom:15px;"><?= count($posts) ?> پست موجود</p>
<a href="create-post.php" class="btn green">+ پست جدید</a>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>عنوان</th>
            <th>دسته‌بندی</th>
            <th>وضعیت</th>
            <th>بازدید</th>
            <th>تاریخ</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($posts as $post): ?>
        <tr>
            <td><?= (int)$post['id'] ?></td>
            <td><?= htmlspecialchars($post['title']) ?></td>
            <td><?= htmlspecialchars($post['category_name'] ?? '—') ?></td>
            <td>
                <span class="badge <?= $post['status'] === 'published' ? 'published' : 'draft' ?>">
                    <?= $post['status'] === 'published' ? 'منتشر' : 'پیش‌نویس' ?>
                </span>
            </td>
            <td><?= (int)$post['views'] ?></td>
            <td><?= htmlspecialchars(substr($post['created_at'], 0, 10)) ?></td>
            <td>
                <a href="edit-post.php?id=<?= (int)$post['id'] ?>" class="btn">ویرایش</a>
                <a href="delete-post.php?id=<?= (int)$post['id'] ?>" class="btn red"
                   onclick="return confirm('آیا از حذف این پست مطمئن هستید؟')">حذف</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div>
</body>
</html>
