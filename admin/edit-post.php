<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت — ویرایش پست</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, Arial, sans-serif; background: #f0f2f5; color: #333; }
        header { background: #2c3e50; color: #fff; padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; }
        header a { color: #fff; text-decoration: none; font-size: 1.3rem; font-weight: bold; }
        nav a { color: #ecf0f1; text-decoration: none; margin-right: 20px; font-size: 0.95rem; }
        nav a:hover { color: #3498db; }
        .container { max-width: 800px; margin: 30px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; font-size: 0.95rem; }
        input[type=text], select, textarea { width: 100%; padding: 10px 14px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem; font-family: inherit; }
        input[type=text]:focus, select:focus, textarea:focus { outline: none; border-color: #3498db; }
        textarea { resize: vertical; }
        .btn { display: inline-block; padding: 11px 28px; background: #27ae60; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-family: inherit; font-size: 1rem; text-decoration: none; }
        .btn:hover { background: #2ecc71; }
        .btn.secondary { background: #95a5a6; margin-right: 10px; }
        .btn.secondary:hover { background: #7f8c8d; }
        .error { padding: 12px 18px; border-radius: 6px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        h2 { margin-bottom: 25px; }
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

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    die('درخواست نامعتبر');
}

// دریافت پست فعلی
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die('پست یافت نشد');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $content     = trim($_POST['content'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $status      = in_array($_POST['status'] ?? '', ['draft', 'published']) ? $_POST['status'] : 'draft';

    if (empty($title)) {
        $errors[] = 'عنوان پست الزامی است.';
    }
    if (empty($content)) {
        $errors[] = 'محتوای پست الزامی است.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE posts
            SET title = :title,
                content = :content,
                category_id = :category_id,
                status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'title'       => $title,
            'content'     => $content,
            'category_id' => $category_id ?: null,
            'status'      => $status,
            'id'          => $id,
        ]);

        header('Location: posts.php?message=updated');
        exit;
    }

    // نمایش مجدد فرم با مقادیر ارسال‌شده در صورت خطا
    $post['title']       = $title;
    $post['content']     = $content;
    $post['category_id'] = $category_id;
    $post['status']      = $status;
}

// دریافت دسته‌بندی‌ها برای فرم
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<div class="card">
    <h2>ویرایش پست</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $e): ?>
                <p><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit-post.php?id=<?= $id ?>">
        <div class="form-group">
            <label for="title">عنوان</label>
            <input type="text" id="title" name="title" required
                   value="<?= htmlspecialchars($post['title']) ?>">
        </div>

        <div class="form-group">
            <label for="category_id">دسته‌بندی</label>
            <select id="category_id" name="category_id">
                <option value="">— بدون دسته‌بندی —</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"
                        <?= (int)$post['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="content">محتوا</label>
            <textarea id="content" name="content" rows="12" required><?= htmlspecialchars($post['content']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">وضعیت</label>
            <select id="status" name="status">
                <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>پیش‌نویس</option>
                <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>انتشار</option>
            </select>
        </div>

        <button type="submit" class="btn">ذخیره تغییرات</button>
        <a href="posts.php" class="btn secondary">انصراف</a>
    </form>
</div>

</div>
</body>
</html>
