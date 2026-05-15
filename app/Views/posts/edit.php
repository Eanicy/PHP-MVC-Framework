<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1>Edit post</h1>
<form method="post" action="/posts/<?= $view->e($post['id']) ?>">
    <input type="hidden" name="_method" value="PUT">
    <div>
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= $view->e($old['title'] ?? '') ?>">
        <?php foreach ($errors['title'] ?? [] as $err): ?>
            <div class="error"><?= $view->e($err) ?></div>
        <?php endforeach; ?>
    </div>
    <div>
        <label for="body">Body</label>
        <textarea id="body" name="body"><?= $view->e($old['body'] ?? '') ?></textarea>
        <?php foreach ($errors['body'] ?? [] as $err): ?>
            <div class="error"><?= $view->e($err) ?></div>
        <?php endforeach; ?>
    </div>
    <button class="btn" type="submit">Update</button>
    <a class="btn btn-secondary" href="/posts/<?= $view->e($post['id']) ?>">Cancel</a>
</form>
<?php $view->end(); ?>
