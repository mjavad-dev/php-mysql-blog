<?php
require_once '../config/database.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    die('درخواست نامعتبر');
}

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
