<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت — داشبورد</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, Arial, sans-serif; background: #f0f2f5; color: #333; }
        header { background: #2c3e50; color: #fff; padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; }
        header a { color: #fff; text-decoration: none; font-size: 1.3rem; font-weight: bold; }
        nav a { color: #ecf0f1; text-decoration: none; margin-right: 20px; font-size: 0.95rem; }
        nav a:hover { color: #3498db; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; border-radius: 8px; padding: 25px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .stat-card .number { font-size: 2.2rem; font-weight: bold; color: #2c3e50; }
        .stat-card .label { color: #888; margin-top: 6px; font-size: 0.95rem; }
        .btn { display: inline-block; padding: 10px 22px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 5px; font-size: 0.95rem; }
        .btn:hover { background: #3498db; }
        .btn.green { background: #27ae60; }
        .btn.green:hover { background: #2ecc71; }
        h2 { margin-bottom: 15px; }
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

$totalPosts      = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$publishedPosts  = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$draftPosts      = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalViews      = $pdo->query("SELECT SUM(views) FROM posts")->fetchColumn() ?? 0;
?>

<h2>داشبورد</h2>

<div class="stats">
    <div class="stat-card">
        <div class="number"><?= (int)$totalPosts ?></div>
        <div class="label">کل پست‌ها</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= (int)$publishedPosts ?></div>
        <div class="label">منتشرشده</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= (int)$draftPosts ?></div>
        <div class="label">پیش‌نویس</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= (int)$totalCategories ?></div>
        <div class="label">دسته‌بندی‌ها</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= (int)$totalViews ?></div>
        <div class="label">کل بازدیدها</div>
    </div>
</div>

<a href="create-post.php" class="btn green">+ ایجاد پست جدید</a>
&nbsp;
<a href="posts.php" class="btn">مدیریت پست‌ها</a>

</div>
</body>
</html>
