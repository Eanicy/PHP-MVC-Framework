<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $view->e($app['name']) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 760px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: .75rem; margin-bottom: 1.5rem; }
        header a { margin-right: 1rem; text-decoration: none; color: #0366d6; }
        h1 { margin-top: 0; }
        form > div { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: .25rem; }
        input[type=text], textarea { width: 100%; padding: .5rem; border: 1px solid #ccc; border-radius: 4px; font: inherit; }
        textarea { min-height: 140px; }
        .btn { display: inline-block; padding: .5rem 1rem; border-radius: 4px; border: none; background: #0366d6; color: white; cursor: pointer; text-decoration: none; font: inherit; }
        .btn-danger { background: #d73a49; }
        .btn-secondary { background: #6a737d; }
        .error { color: #d73a49; font-size: .9rem; margin-top: .25rem; }
        .post-card { border: 1px solid #eaecef; border-radius: 6px; padding: 1rem; margin-bottom: 1rem; }
        .meta { color: #6a737d; font-size: .85rem; }
        .actions form { display: inline; }
    </style>
</head>
<body>
<header>
    <strong><?= $view->e($app['name']) ?></strong>
    <nav>
        <a href="/">Home</a>
        <a href="/posts">Posts</a>
        <a href="/posts/create">New Post</a>
    </nav>
</header>
<main>
    <?= $view->section('content') ?>
</main>
</body>
</html>
