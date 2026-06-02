<?php // ContactController::edit() and failed update() requests render this template. ?>
<?php $view->extend('layouts.app'); $view->start('content'); ?>
<?php // Page heading for the update workflow. ?>
<h1>Edit contact</h1>
<?php // The form posts to the contact resource; hidden _method below turns POST into PUT. ?>
<form method="post" action="/contacts/<?= $view->escape($contact['id']) ?>" novalidate>
    <?php // Method spoofing lets HttpMethod::fromRequest() route this submission to ContactController::update(). ?>
    <input type="hidden" name="_method" value="PUT">
    <?php // Name field is required and uses $old so failed validation keeps the submitted value. ?>
    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= $view->escape($old['name'] ?? '') ?>">
        <?php // Render validation messages for name. ?>
        <?php foreach ($errors['name'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
    </div>
    <?php // Email and phone fields share a responsive row. ?>
    <div class="row">
        <div>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= $view->escape($old['email'] ?? '') ?>">
            <?php // Render validation messages for email. ?>
            <?php foreach ($errors['email'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
        </div>
        <div>
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= $view->escape($old['phone'] ?? '') ?>">
            <?php // Render validation messages for phone. ?>
            <?php foreach ($errors['phone'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
        </div>
    </div>
    <?php // Company is validated by ContactController::update() rules. ?>
    <div>
        <label for="company">Company</label>
        <input type="text" id="company" name="company" value="<?= $view->escape($old['company'] ?? '') ?>">
        <?php // Render validation messages for company. ?>
        <?php foreach ($errors['company'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
    </div>
    <?php // Notes remain optional and can be blank. ?>
    <div>
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes"><?= $view->escape($old['notes'] ?? '') ?></textarea>
    </div>
    <?php // Save submits to update(); cancel returns to the contact detail route. ?>
    <button class="btn" type="submit">Save changes</button>
    <a class="btn btn-secondary" href="/contacts/<?= $view->escape($contact['id']) ?>">Cancel</a>
</form>
<?php // Stop the content section for layouts/app.php. ?>
<?php $view->end(); ?>
