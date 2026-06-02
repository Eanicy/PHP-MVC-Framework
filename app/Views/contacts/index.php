<?php // ContactController::index() renders this template after loading $contacts and $q. ?>
<?php $view->extend('layouts.app'); $view->start('content'); ?>
<?php // Page heading for the list/search screen. ?>
<h1>Contacts</h1>

<?php // Toolbar contains the GET search form and a link to the create route. ?>
<div class="toolbar">
    <?php // Submitting this form reloads GET /contacts?q=... and returns to ContactController::index(). ?>
    <form method="get" action="/contacts">
        <?php // Preserve the current search term in the input after searching. ?>
        <input type="text" name="q" value="<?= $view->escape($q) ?>" placeholder="Search name, email, phone, or company">
        <?php // Submit the search form. ?>
        <button class="btn btn-secondary" type="submit">Search</button>
        <?php // Show a clear link only when a search term is active. ?>
        <?php if ($q !== ''): ?><a class="btn btn-secondary" href="/contacts">Clear</a><?php endif; ?>
    </form>
    <?php // Navigate to GET /contacts/create, handled by ContactController::create(). ?>
    <a class="btn" href="/contacts/create">+ New contact</a>
</div>

<?php // If the repository returned no rows, show an empty/search-specific message. ?>
<?php if (empty($contacts)): ?>
    <p class="meta"><?= $q !== '' ? 'No contacts match the search.' : 'No contacts yet.' ?></p>
<?php else: ?>
<?php // Otherwise render the contact rows in a table. ?>
<table>
    <?php // Column headings for each contact attribute and row actions. ?>
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Company</th><th>Actions</th></tr></thead>
    <tbody>
    <?php // Loop over contacts loaded by Contact::all() or Contact::search(). ?>
    <?php foreach ($contacts as $c): ?>
        <tr>
            <?php // Name links to GET /contacts/{id}, handled by ContactController::show(). ?>
            <td><a href="/contacts/<?= $view->escape($c['id']) ?>"><?= $view->escape($c['name']) ?></a></td>
            <?php // Escape optional email before output so user data cannot inject HTML. ?>
            <td><?= $view->escape($c['email']) ?></td>
            <?php // Escape optional phone before output. ?>
            <td><?= $view->escape($c['phone']) ?></td>
            <?php // Escape optional company before output. ?>
            <td><?= $view->escape($c['company']) ?></td>
            <td>
                <?php // Edit link goes to GET /contacts/{id}/edit, handled by ContactController::edit(). ?>
                <a class="btn btn-small btn-secondary" href="/contacts/<?= $view->escape($c['id']) ?>/edit">Edit</a>
                <?php // Delete form posts to /contacts/{id}; _method below turns it into DELETE in HttpMethod::fromRequest(). ?>
                <form class="inline-form" method="post" action="/contacts/<?= $view->escape($c['id']) ?>" onsubmit="return confirm('Delete this contact?');">
                    <?php // Hidden method override lets an HTML form reach the DELETE route. ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <?php // Submit deletion to ContactController::destroy(). ?>
                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php // Stop the content section so layouts/app.php can insert it. ?>
<?php $view->end(); ?>
