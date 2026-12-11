<h1><?= esc($article['title']) ?></h1>

<p>
    Category: <?= esc($article['category_name'] ?? 'Uncategorized') ?> |
    Author: <?= esc($article['author_name'] ?? 'Unknown') ?> |
    Status: <?= esc($article['status']) ?> |
    Date: <?= esc($article['published_at'] ?? $article['created_at']) ?>
</p>

<?php if ($article['status'] !== 'Published'): ?>
    <p class="msg-error"><strong>Preview Only:</strong> This article is not published yet.</p>
<?php endif; ?>

<?php if (! empty($article['image'])): ?>
    <p>
        <img src="<?= base_url('uploads/articles/' . esc($article['image'])) ?>" alt="<?= esc($article['title']) ?>" width="400">
    </p>
<?php endif; ?>

<?php if (! empty($article['summary'])): ?>
    <p><strong><?= esc($article['summary']) ?></strong></p>
<?php endif; ?>

<div>
    <?= nl2br(esc($article['content'])) ?>
</div>

<p><a href="<?= site_url('/') ?>">Back to Home</a></p>
