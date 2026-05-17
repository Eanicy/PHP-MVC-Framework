<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $view->escape($app['name']) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: .75rem; margin-bottom: 1.5rem; }
        header a { margin-right: 1rem; text-decoration: none; color: #0366d6; }
        h1 { margin-top: 0; }
        form > div { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: .25rem; }
        input[type=text], input[type=email], input[type=tel], textarea {
            width: 100%; padding: .5rem; border: 1px solid #ccc; border-radius: 4px; font: inherit;
        }
        textarea { min-height: 120px; }
        .btn { display: inline-block; padding: .5rem 1rem; border-radius: 4px; border: none; background: #0366d6; color: white; cursor: pointer; text-decoration: none; font: inherit; }
        .btn-danger { background: #d73a49; }
        .btn-secondary { background: #6a737d; }
        .btn-small { padding: .25rem .6rem; font-size: .85rem; }
        .error { color: #d73a49; font-size: .9rem; margin-top: .25rem; }
        .meta { color: #6a737d; font-size: .85rem; }
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        th, td { padding: .55rem .75rem; border-bottom: 1px solid #eaecef; text-align: left; vertical-align: top; }
        th { background: #f6f8fa; font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; color: #444; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .card { border: 1px solid #eaecef; border-radius: 6px; padding: 1rem; }
        .card .label { font-size: .75rem; color: #6a737d; text-transform: uppercase; letter-spacing: .05em; }
        .card .value { font-size: 1.6rem; font-weight: 700; margin-top: .25rem; }
        .toolbar { display: flex; gap: .5rem; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; }
        .toolbar form { display: flex; gap: .5rem; flex: 1; min-width: 240px; }
        .inline-form { display: inline; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 600px) { .row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<header>
    <strong><?= $view->escape($app['name']) ?></strong>
    <nav>
        <a href="/">Home</a>
        <a href="/contacts">Contacts</a>
        <a href="/contacts/create">New Contact</a>
    </nav>
</header>
<main>
    <?= $view->section('content') ?>
</main>
</body>
</html>
