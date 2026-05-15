<?php $view->extend('layouts.app'); $view->start('content'); ?>
<article>
    <h1><?= $view->e($post['title']) ?></h1>
    <div class="meta">Created <?= $view->e($post['created_at']) ?></div>
    <p><?= nl2br($view->e($post['body'])) ?></p>
</article>

<p class="actions">
    <a class="btn" href="/posts/<?= $view->e($post['id']) ?>/edit">Edit</a>
    <form method="post" action="/posts/<?= $view->e($post['id']) ?>" onsubmit="return confirm('Delete this post?');">
        <input type="hidden" name="_method" value="DELETE">
        <button class="btn btn-danger" type="submit">Delete</button>
    </form>
    <a class="btn btn-secondary" href="/posts">Back</a>
</p>
<?php $view->end(); ?>
