<?php $view->extend('layouts.app'); $view->start('content'); ?>
<h1>Posts</h1>
<p><a class="btn" href="/posts/create">+ New post</a></p>

<?php if (empty($posts)): ?>
    <p><em>No posts yet.</em></p>
<?php else: foreach ($posts as $post): ?>
    <article class="post-card">
        <h3><a href="/posts/<?= $view->e($post['id']) ?>"><?= $view->e($post['title']) ?></a></h3>
        <div class="meta">Created <?= $view->e($post['created_at']) ?></div>
    </article>
<?php endforeach; endif; ?>
<?php $view->end(); ?>
