<?php // Use the shared app layout, then start capturing the content section it will insert. ?>
<?php $view->extend('layouts.app'); $view->start('content'); ?>
<?php // Show the configured application name as the home page heading. ?>
<h1><?= $view->escape($app['name']) ?></h1>
<?php // Short static description for the dashboard page. ?>
<p class="meta">A simple address book built on top of the framework.</p>

<?php // Dashboard cards display totals loaded by HomeController::index() from Contact::totals(). ?>
<div class="cards">
    <?php // Total contact count. ?>
    <div class="card">
        <div class="label">Contacts</div>
        <div class="value"><?= $view->escape($totals['total']) ?></div>
    </div>
    <?php // Count of contacts with an email address. ?>
    <div class="card">
        <div class="label">With email</div>
        <div class="value"><?= $view->escape($totals['with_email']) ?></div>
    </div>
    <?php // Count of contacts with a phone number. ?>
    <div class="card">
        <div class="label">With phone</div>
        <div class="value"><?= $view->escape($totals['with_phone']) ?></div>
    </div>
    <?php // Count of contacts with a company value. ?>
    <div class="card">
        <div class="label">With company</div>
        <div class="value"><?= $view->escape($totals['with_company']) ?></div>
    </div>
</div>

<?php // Action links navigate to the contacts index and create routes. ?>
<p><a class="btn" href="/contacts">Browse contacts</a> <a class="btn btn-secondary" href="/contacts/create">Add new</a></p>
<?php // Stop capturing the content section so the layout can render it. ?>
<?php $view->end(); ?>
