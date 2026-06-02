<?php // Shared layout rendered by Engine after a page calls $view->extend('layouts.app'). ?>
<!doctype html>
<?php // Declare the document language for browsers and assistive technologies. ?>
<html lang="en">
<head>
    <?php // Use UTF-8 so contact names and notes render correctly. ?>
    <meta charset="utf-8">
    <?php // Read the app name from config/app.php through Engine globals and escape it for HTML. ?>
    <title><?= $view->escape($app['name']) ?></title>
    <?php // Inline CSS keeps this small demo framework self-contained without an asset pipeline. ?>
    <style>
        /* Page body sizing and typography shared by every rendered view. */
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        /* Top navigation layout used by this layout's header. */
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: .75rem; margin-bottom: 1.5rem; }
        /* Navigation links point back to routes defined in routes/web.php. */
        header a { margin-right: 1rem; text-decoration: none; color: #0366d6; }
        /* Remove extra top spacing from page headings. */
        h1 { margin-top: 0; }
        /* Space stacked form controls in create/edit templates. */
        form > div { margin-bottom: 1rem; }
        /* Make labels easier to scan above inputs. */
        label { display: block; font-weight: 600; margin-bottom: .25rem; }
        /* Shared text input and textarea styling for contact forms. */
        input[type=text], textarea {
            width: 100%; padding: .5rem; border: 1px solid #ccc; border-radius: 4px; font: inherit;
        }
        /* Give notes fields room for multi-line text. */
        textarea { min-height: 120px; }
        /* Primary button/link style used for main actions. */
        .btn { display: inline-block; padding: .5rem 1rem; border-radius: 4px; border: none; background: #0366d6; color: white; cursor: pointer; text-decoration: none; font: inherit; }
        /* Destructive delete button styling used on the contacts list. */
        .btn-danger { background: #d73a49; }
        /* Secondary action styling used for cancel/search/back links. */
        .btn-secondary { background: #6a737d; }
        /* Smaller buttons used inside table rows. */
        .btn-small { padding: .25rem .6rem; font-size: .85rem; }
        /* Validation message styling used by create/edit form templates. */
        .error { color: #d73a49; font-size: .9rem; margin-top: .25rem; }
        /* Muted helper text used for timestamps and empty states. */
        .meta { color: #6a737d; font-size: .85rem; }
        /* Table layout used by list and detail templates. */
        table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        /* Table cell spacing and borders. */
        th, td { padding: .55rem .75rem; border-bottom: 1px solid #eaecef; text-align: left; vertical-align: top; }
        /* Table header styling for list/detail labels. */
        th { background: #f6f8fa; font-size: .8rem; text-transform: uppercase; letter-spacing: .05em; color: #444; }
        /* Responsive card grid used by home.php dashboard totals. */
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        /* Individual dashboard card border and spacing. */
        .card { border: 1px solid #eaecef; border-radius: 6px; padding: 1rem; }
        /* Dashboard card label styling. */
        .card .label { font-size: .75rem; color: #6a737d; text-transform: uppercase; letter-spacing: .05em; }
        /* Dashboard card numeric value styling. */
        .card .value { font-size: 1.6rem; font-weight: 700; margin-top: .25rem; }
        /* Search/action toolbar used by contacts/index.php. */
        .toolbar { display: flex; gap: .5rem; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; }
        /* Search form layout inside the toolbar. */
        .toolbar form { display: flex; gap: .5rem; flex: 1; min-width: 240px; }
        /* Keeps delete forms inline inside table action cells. */
        .inline-form { display: inline; }
        /* Two-column form layout used for email/phone fields. */
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        /* Collapse form rows on small screens. */
        @media (max-width: 600px) { .row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<?php // Shared header appears above every page rendered through this layout. ?>
<header>
    <?php // App name links visually to the title but stays as text to avoid changing routes. ?>
    <strong><?= $view->escape($app['name']) ?></strong>
    <?php // Navigation links target routes registered in routes/web.php. ?>
    <nav>
        <a href="/">Home</a>
        <a href="/contacts">Contacts</a>
        <a href="/contacts/create">New Contact</a>
    </nav>
</header>
<?php // Main content is filled by the current page's captured content section. ?>
<main>
    <?php // Engine::section('content') returns the output captured between $view->start() and $view->end(). ?>
    <?= $view->section('content') ?>
</main>
</body>
</html>
