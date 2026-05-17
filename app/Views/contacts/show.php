<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1><?= $view->escape($contact['name']) ?></h1>
<p class="meta">Added <?= $view->escape($contact['created_at']) ?> &middot; last updated <?= $view->escape($contact['updated_at']) ?></p>

<table>
    <?php if (!empty($contact['email'])): ?>
        <tr><th style="width:10rem">Email</th><td><a href="mailto:<?= $view->escape($contact['email']) ?>"><?= $view->escape($contact['email']) ?></a></td></tr>
    <?php endif; ?>
    <?php if (!empty($contact['phone'])): ?>
        <tr><th>Phone</th><td><?= $view->escape($contact['phone']) ?></td></tr>
    <?php endif; ?>
    <?php if (!empty($contact['company'])): ?>
        <tr><th>Company</th><td><?= $view->escape($contact['company']) ?></td></tr>
    <?php endif; ?>
</table>

<?php if (!empty($contact['notes'])): ?>
    <h2>Notes</h2>
    <p><?= nl2br($view->escape($contact['notes'])) ?></p>
<?php endif; ?>

<p>
    <a class="btn" href="/contacts/<?= $view->escape($contact['id']) ?>/edit">Edit</a>
    <form class="inline-form" method="post" action="/contacts/<?= $view->escape($contact['id']) ?>" onsubmit="return confirm('Delete this contact?');">
        <input type="hidden" name="_method" value="DELETE">
        <button class="btn btn-danger" type="submit">Delete</button>
    </form>
    <a class="btn btn-secondary" href="/contacts">Back to list</a>
</p>
<?php $view->end(); ?>
