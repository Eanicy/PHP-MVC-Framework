<?php // ContactController::show() renders this template with one $contact row. ?>
<?php $view->extend('layouts.app'); $view->start('content'); ?>
<?php // Show the contact name as the page heading. ?>
<h1><?= $view->escape($contact['name']) ?></h1>
<?php // Display timestamps stored by create/update workflows. ?>
<p class="meta">Added <?= $view->escape($contact['created_at']) ?> &middot; last updated <?= $view->escape($contact['updated_at']) ?></p>

<?php // Table displays only optional fields that have values. ?>
<table>
    <?php // Show email row only when the contact has an email. ?>
    <?php if (!empty($contact['email'])): ?>
        <tr><th style="width:10rem">Email</th><td><a href="mailto:<?= $view->escape($contact['email']) ?>"><?= $view->escape($contact['email']) ?></a></td></tr>
    <?php endif; ?>
    <?php // Show phone row only when the contact has a phone number. ?>
    <?php if (!empty($contact['phone'])): ?>
        <tr><th>Phone</th><td><?= $view->escape($contact['phone']) ?></td></tr>
    <?php endif; ?>
    <?php // Show company row only when the contact has a company. ?>
    <?php if (!empty($contact['company'])): ?>
        <tr><th>Company</th><td><?= $view->escape($contact['company']) ?></td></tr>
    <?php endif; ?>
</table>

<?php // Render notes only when they are present. ?>
<?php if (!empty($contact['notes'])): ?>
    <h2>Notes</h2>
    <?php // Escape notes, then convert newlines to <br> for display. ?>
    <p><?= nl2br($view->escape($contact['notes'])) ?></p>
<?php endif; ?>

<?php // Actions let the user edit this contact or return to the list. ?>
<p>
    <a class="btn" href="/contacts/<?= $view->escape($contact['id']) ?>/edit">Edit</a>
    <a class="btn btn-secondary" href="/contacts">Back to list</a>
</p>
<?php // Stop the content section for layouts/app.php. ?>
<?php $view->end(); ?>
