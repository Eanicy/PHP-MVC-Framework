<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1>Edit contact</h1>
<form method="post" action="/contacts/<?= $view->escape($contact['id']) ?>">
    <input type="hidden" name="_method" value="PUT">
    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= $view->escape($old['name'] ?? '') ?>">
        <?php foreach ($errors['name'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
    </div>
    <div class="row">
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $view->escape($old['email'] ?? '') ?>">
            <?php foreach ($errors['email'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
        </div>
        <div>
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?= $view->escape($old['phone'] ?? '') ?>">
        </div>
    </div>
    <div>
        <label for="company">Company</label>
        <input type="text" id="company" name="company" value="<?= $view->escape($old['company'] ?? '') ?>">
    </div>
    <div>
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes"><?= $view->escape($old['notes'] ?? '') ?></textarea>
    </div>
    <button class="btn" type="submit">Save changes</button>
    <a class="btn btn-secondary" href="/contacts/<?= $view->escape($contact['id']) ?>">Cancel</a>
</form>
<?php $view->end(); ?>
