<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1><?= $view->escape($app['name']) ?></h1>
<p class="meta">A simple address book built on top of the framework.</p>

<div class="cards">
    <div class="card">
        <div class="label">Contacts</div>
        <div class="value"><?= $view->escape($totals['total']) ?></div>
    </div>
    <div class="card">
        <div class="label">With email</div>
        <div class="value"><?= $view->escape($totals['with_email']) ?></div>
    </div>
    <div class="card">
        <div class="label">With phone</div>
        <div class="value"><?= $view->escape($totals['with_phone']) ?></div>
    </div>
    <div class="card">
        <div class="label">With company</div>
        <div class="value"><?= $view->escape($totals['with_company']) ?></div>
    </div>
</div>

<p><a class="btn" href="/contacts">Browse contacts</a> <a class="btn btn-secondary" href="/contacts/create">Add new</a></p>
<?php $view->end(); ?>
