موضوع و محتوای جلسه:
پروژه: سیستم وبلاگ

CRUD کامل با PHP و MySQL

یک سیستم وبلاگ حرفه‌ای با
مدیریت پست‌ها، دسته‌بندی و جستجو می‌سازیم

مدرس

لقمان آوند

رویکرد

AI-First
=======
ساختار پروژه
ساختار فایل‌ها
FOLDER STRUCTURE
blog/
├── config/
│   └── database.php      # تنظیمات اتصال
├── includes/
│   ├── header.php        # هدر مشترک
│   └── footer.php        # فوتر مشترک
├── admin/
│   ├── index.php         # داشبورد مدیریت
│   ├── posts.php         # لیست پست‌ها
│   ├── create-post.php   # ایجاد پست
│   └── edit-post.php     # ویرایش پست
├── index.php             # صفحه اصلی
├── post.php              # نمایش پست
└── search.php            # جستجو
=======
طراحی دیتابیس
جداول دیتابیس
SQL
-- جدول دسته‌بندی‌ها
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول پست‌ها
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    status ENUM('draft', 'published') DEFAULT 'draft',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
=======
گام ۱
فایل اتصال به دیتابیس
CONFIG/DATABASE.PHP
<?php
$host = 'localhost';
$dbname = 'blog_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("خطا در اتصال: " . $e->getMessage());
}
=======
گام ۲
صفحه اصلی — نمایش پست‌ها
INDEX.PHP
<?php
require_once 'config/database.php';
require_once 'includes/header.php';

// دریافت پست‌های منتشرشده
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT 10
");
$posts = $stmt->fetchAll();
?>

<div class="posts-grid">
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <img src="<?= htmlspecialchars($post['image']) ?>" alt="">
            <h2><a href="post.php?slug=<?= $post['slug'] ?>">
                <?= htmlspecialchars($post['title']) ?>
            </a></h2>
            <span class="category"><?= htmlspecialchars($post['category_name']) ?></span>
        </article>
    <?php endforeach; ?>
</div>
=======
گام ۳
نمایش تکی پست
POST.PHP
<?php
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';

// دریافت پست با prepared statement
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name 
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

<article>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <div class="meta">
        <span><?= $post['category_name'] ?></span>
        <span><?= $post['views'] ?> بازدید</span>
    </div>
    <div class="content">
        <?= nl2br(htmlspecialchars($post['content'])) ?>
    </div>
</article>
=======
گام ۴
پنل مدیریت — لیست پست‌ها
ADMIN/POSTS.PHP
<?php
require_once '../config/database.php';

// دریافت همه پست‌ها
$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<table>
    <thead>
        <tr>
            <th>عنوان</th>
            <th>وضعیت</th>
            <th>بازدید</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($posts as $post): ?>
        <tr>
            <td><?= htmlspecialchars($post['title']) ?></td>
            <td><?= $post['status'] === 'published' ? 'منتشر' : 'پیش‌نویس' ?></td>
            <td><?= $post['views'] ?></td>
            <td>
                <a href="edit-post.php?id=<?= $post['id'] ?>">ویرایش</a>
                <a href="delete-post.php?id=<?= $post['id'] ?>">حذف</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
=======
گام ۵
ایجاد پست جدید
ADMIN/CREATE-POST.PHP
<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = (int) $_POST['category_id'];
    $status = $_POST['status'];
    
    // ساخت slug از عنوان
    $slug = preg_replace('/[^a-z0-9\-]/', '', 
            str_replace(' ', '-', strtolower($title)));
    $slug .= '-' . time(); // یکتا کردن
    
    $stmt = $pdo->prepare("
        INSERT INTO posts (title, slug, content, category_id, status)
        VALUES (:title, :slug, :content, :category_id, :status)
    ");
    
    $stmt->execute([
        'title' => $title,
        'slug' => $slug,
        'content' => $content,
        'category_id' => $category_id,
        'status' => $status,
    ]);
    
    header('Location: posts.php?message=created');
    exit;
}
=======
فرم ایجاد
فرم HTML ایجاد پست
HTML
<form method="POST" action="">
    <div class="form-group">
        <label>عنوان</label>
        <input type="text" name="title" required>
    </div>
    
    <div class="form-group">
        <label>دسته‌بندی</label>
        <select name="category_id">
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>محتوا</label>
        <textarea name="content" rows="10" required></textarea>
    </div>
    
    <div class="form-group">
        <label>وضعیت</label>
        <select name="status">
            <option value="draft">پیش‌نویس</option>
            <option value="published">انتشار</option>
        </select>
    </div>
    
    <button type="submit">ذخیره پست</button>
</form>
=======
گام ۶
ویرایش پست
ADMIN/EDIT-POST.PHP
<?php
require_once '../config/database.php';

$id = (int) $_GET['id'];

// دریافت پست فعلی
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die('پست یافت نشد');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        UPDATE posts 
        SET title = :title, 
            content = :content, 
            category_id = :category_id,
            status = :status
        WHERE id = :id
    ");
    
    $stmt->execute([
        'title' => trim($_POST['title']),
        'content' => trim($_POST['content']),
        'category_id' => (int) $_POST['category_id'],
        'status' => $_POST['status'],
        'id' => $id,
    ]);
    
    header('Location: posts.php?message=updated');
    exit;
}
=======
گام ۷
حذف پست
ADMIN/DELETE-POST.PHP
<?php
require_once '../config/database.php';

$id = (int) $_GET['id'];

// بررسی وجود پست
$stmt = $pdo->prepare("SELECT id FROM posts WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    die('پست یافت نشد');
}

// حذف پست
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);

header('Location: posts.php?message=deleted');
exit;
نکته امنیتی

در پروژه واقعی، حذف باید با تأیید کاربر (JavaScript confirm یا صفحه تأیید) انجام شود
=======
گام ۸
جستجوی پست‌ها
SEARCH.PHP
<?php
require_once 'config/database.php';

$query = trim($_GET['q'] ?? '');
$posts = [];

if (!empty($query)) {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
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
?>

<form method="GET" action="search.php">
    <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="جستجو...">
    <button type="submit">جستجو</button>
</form>

<p><?= count($posts) ?> نتیجه برای "<?= htmlspecialchars($query) ?>"</p>
=======
گام ۹
فیلتر بر اساس دسته‌بندی
CATEGORY.PHP
<?php
require_once 'config/database.php';

$slug = $_GET['slug'] ?? '';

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
?>

<h1>دسته‌بندی: <?= htmlspecialchars($category['name']) ?></h1>
<p><?= count($posts) ?> پست در این دسته</p>
=======
گام ۱۰
صفحه‌بندی (Pagination)
PHP
<?php
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

// تعداد کل پست‌ها
$total = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$totalPages = ceil($total / $perPage);

// دریافت پست‌های صفحه فعلی
$stmt = $pdo->prepare("
    SELECT * FROM posts 
    WHERE status = 'published'
    ORDER BY created_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<!-- لینک‌های صفحه‌بندی -->
<nav class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" 
           class="<?= $i === $page ? 'active' : '' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>
</nav>
=======
نکات امنیتی
امنیت در پروژه
Prepared Statements

جلوگیری از SQL Injection

htmlspecialchars()

جلوگیری از XSS

Type Casting

(int) برای مقادیر عددی

Validation

اعتبارسنجی ورودی‌ها
=======
پیش‌نمایش
جلسه بعد: سیستم لاگین

در جلسه آینده، یک سیستم احراز هویت کامل می‌سازیم

ثبت‌نام کاربر
ورود امن
مدیریت Session
CSRF Protection
=======
سیستم وبلاگ کامل با PHP و MySQL

CRUD، جستجو، دسته‌بندی و صفحه‌بندی را یاد گرفتید

«پروژه‌های واقعی، بهترین راه یادگیری هستند.»

تمرین: قابلیت آپلود تصویر به پروژه اضافه کنید
=======
