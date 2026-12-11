<h1><?= esc($title) ?></h1>

<p>
    Categories:
    <a href="<?= site_url('/') ?>">All</a>
    <?php foreach ($categories as $cat): ?>
        | <a href="<?= site_url('category/' . $cat['id']) ?>"><?= esc($cat['name']) ?></a>
    <?php endforeach; ?>
</p>

<form method="get" action="<?= $currentCategory ? site_url('category/' . $currentCategory['id']) : site_url('/') ?>">
    <label for="search">Search:</label>
    <input type="text" id="search" name="search" value="<?= esc($search) ?>" placeholder="Keyword...">
    <button type="submit">Search</button>
    <?php if ($search !== ''): ?>
        <a href="<?= $currentCategory ? site_url('category/' . $currentCategory['id']) : site_url('/') ?>">Clear</a>
    <?php endif; ?>
</form>

<hr>

<?php if (empty($articles)): ?>
    <p>No published articles found.</p>
<?php else: ?>
    <?php foreach ($articles as $article): ?>
        <div class="article-item">
            <h2>
                <a href="<?= site_url('article/' . $article['id']) ?>">
                    <?= esc($article['title']) ?>
                </a>
            </h2>
            <p>
                Category: <?= esc($article['category_name'] ?? 'Uncategorized') ?> |
                Author: <?= esc($article['author_name'] ?? 'Unknown') ?> |
                Published: <?= esc($article['published_at'] ?? $article['created_at']) ?>
            </p>

            <?php if (! empty($article['image'])): ?>
                <p>
                    <img src="<?= base_url('uploads/articles/' . esc($article['image'])) ?>" alt="<?= esc($article['title']) ?>" width="220">
                </p>
            <?php endif; ?>

            <?php if (! empty($article['summary'])): ?>
                <p><?= esc($article['summary']) ?></p>
            <?php endif; ?>

            <p><a href="<?= site_url('article/' . $article['id']) ?>">Read More</a></p>
        </div>
    <?php endforeach; ?>

    <?= $pager->links('default', 'plain') ?>
<?php endif; ?>
