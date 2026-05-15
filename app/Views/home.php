<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1>Welcome to <?= $view->e($app['name']) ?></h1>
<p>This MVP demonstrates a custom PHP 8.3 MVC framework with PSR-4 autoloading, a DI container, and SOLID design.</p>
<p><a class="btn" href="/posts">View posts</a></p>
<?php $view->end(); ?>
