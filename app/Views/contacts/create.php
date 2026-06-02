<?php // ContactController::create() and failed store() requests render this template. ?>
<?php $view->extend('layouts.app'); $view->start('content'); ?>
<?php // Page heading for the creation workflow. ?>
<h1>New contact</h1>
<?php // POST /contacts is routed to ContactController::store(). ?>
<form method="post" action="/contacts" novalidate>
    <?php // Name field is required and redisplays old submitted data after validation errors. ?>
    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= $view->escape($old['name'] ?? '') ?>">
        <?php // Render validation messages created by Validator for the name field. ?>
        <?php foreach ($errors['name'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
    </div>
    <?php // Email and phone sit side by side on wider screens. ?>
    <div class="row">
        <div>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= $view->escape($old['email'] ?? '') ?>">
            <?php // Render email validation messages after a failed submit. ?>
            <?php foreach ($errors['email'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
        </div>
        <div>
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= $view->escape($old['phone'] ?? '') ?>">
            <?php // Render phone validation messages after a failed submit. ?>
            <?php foreach ($errors['phone'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
        </div>
    </div>
    <?php // Company field is required by ContactController::store() rules. ?>
    <div>
        <label for="company">Company</label>
        <input type="text" id="company" name="company" value="<?= $view->escape($old['company'] ?? '') ?>">
        <?php // Render company validation messages after a failed submit. ?>
        <?php foreach ($errors['company'] ?? [] as $err): ?><div class="error"><?= $view->escape($err) ?></div><?php endforeach; ?>
    </div>
    <?php // Notes are optional and stored as null when left blank by extractFormFields(). ?>
    <div>
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes"><?= $view->escape($old['notes'] ?? '') ?></textarea>
    </div>
    <?php // Save submits the form to store(); cancel returns to the contacts list. ?>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-secondary" href="/contacts">Cancel</a>
</form>
<?php // Stop the content section for layouts/app.php. ?>
<?php $view->end(); ?>
