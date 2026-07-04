<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وبلاگ</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, Arial, sans-serif; background: #f5f5f5; color: #333; }
        header { background: #2c3e50; color: #fff; padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; }
        header a { color: #fff; text-decoration: none; font-size: 1.4rem; font-weight: bold; }
        nav a { color: #ecf0f1; text-decoration: none; margin-right: 20px; font-size: 0.95rem; }
        nav a:hover { color: #3498db; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .posts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .post-card { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: transform 0.2s; }
        .post-card:hover { transform: translateY(-4px); }
        .post-card img { width: 100%; height: 180px; object-fit: cover; background: #dfe6e9; display: block; }
        .post-card-body { padding: 18px; }
        .post-card h2 { font-size: 1.05rem; margin-bottom: 10px; }
        .post-card h2 a { color: #2c3e50; text-decoration: none; }
        .post-card h2 a:hover { color: #3498db; }
        .category { display: inline-block; background: #3498db; color: #fff; padding: 3px 10px; border-radius: 12px; font-size: 0.8rem; }
        form.search-form { display: flex; gap: 10px; margin-bottom: 25px; }
        form.search-form input[type=text] { flex: 1; padding: 10px 14px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem; font-family: inherit; }
        form.search-form button { padding: 10px 22px; background: #2c3e50; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-family: inherit; }
        form.search-form button:hover { background: #3498db; }
        .pagination { margin-top: 30px; display: flex; gap: 8px; justify-content: center; }
        .pagination a { padding: 8px 14px; background: #fff; border: 1px solid #ccc; border-radius: 5px; color: #2c3e50; text-decoration: none; }
        .pagination a.active, .pagination a:hover { background: #2c3e50; color: #fff; border-color: #2c3e50; }
        article.single-post { background: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        article.single-post h1 { font-size: 1.6rem; margin-bottom: 12px; }
        .meta { color: #888; font-size: 0.9rem; margin-bottom: 20px; }
        .meta span { margin-left: 15px; }
        .content { line-height: 2; font-size: 1rem; }
        .message { padding: 12px 18px; border-radius: 6px; margin-bottom: 20px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<header>
    <a href="/blog/index.php">وبلاگ</a>
    <nav>
        <a href="/blog/index.php">خانه</a>
        <a href="/blog/search.php">جستجو</a>
        <a href="/blog/admin/index.php">پنل مدیریت</a>
    </nav>
</header>
<div class="container">
