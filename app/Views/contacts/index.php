<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1>Contacts</h1>

<div class="toolbar">
    <form method="get" action="/contacts">
        <input type="text" name="q" value="<?= $view->escape($q) ?>" placeholder="Search name, email, phone, or company">
        <button class="btn btn-secondary" type="submit">Search</button>
        <?php if ($q !== ''): ?><a class="btn btn-secondary" href="/contacts">Clear</a><?php endif; ?>
    </form>
    <a class="btn" href="/contacts/create">+ New contact</a>
</div>

<?php if (empty($contacts)): ?>
    <p class="meta"><?= $q !== '' ? 'No contacts match the search.' : 'No contacts yet.' ?></p>
<?php else: ?>
<table>
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($contacts as $c): ?>
        <tr>
            <td><a href="/contacts/<?= $view->escape($c['id']) ?>"><?= $view->escape($c['name']) ?></a></td>
            <td><?= $view->escape($c['email']) ?></td>
            <td><?= $view->escape($c['phone']) ?></td>
            <td><?= $view->escape($c['company']) ?></td>
            <td><a class="btn btn-small btn-secondary" href="/contacts/<?= $view->escape($c['id']) ?>/edit">Edit</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php $view->end(); ?>
