<h1>Manage Articles</h1>

<p>
    <a href="<?= site_url('admin/articles/create') ?>">+ Add New Article</a>
</p>

<p>
    Filter by status:
    <a href="<?= site_url('admin/articles') ?>">All</a> |
    <a href="<?= site_url('admin/articles?status=Draft') ?>">Draft</a> |
    <a href="<?= site_url('admin/articles?status=Submitted') ?>">Submitted</a> |
    <a href="<?= site_url('admin/articles?status=Published') ?>">Published</a> |
    <a href="<?= site_url('admin/articles?status=Rejected') ?>">Rejected</a>
</p>

<?php if (empty($articles)): ?>
    <p>No articles found.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Status</th>
            <th>Review Note</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($articles as $article): ?>
            <?php
                $isOwner    = ((int) $article['user_id'] === (int) $currentUserId);
                $canModify  = ($role === 'Admin') || ($isOwner && in_array($article['status'], ['Draft', 'Rejected'], true));
                $canSubmit  = ($isOwner || $role === 'Admin') && in_array($article['status'], ['Draft', 'Rejected'], true);
            ?>
            <tr>
                <td><?= esc($article['id']) ?></td>
                <td>
                    <?php if (! empty($article['image'])): ?>
                        <img src="<?= base_url('uploads/articles/' . esc($article['image'])) ?>" alt="Thumbnail" width="80">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>
                <td>
                    <a href="<?= site_url('article/' . $article['id']) ?>"><?= esc($article['title']) ?></a>
                </td>
                <td><?= esc($article['category_name'] ?? 'Uncategorized') ?></td>
                <td><?= esc($article['author_name'] ?? 'Unknown') ?></td>
                <td><?= esc($article['status']) ?></td>
                <td><?= esc($article['review_note'] ?? '-') ?></td>
                <td>
                    <?php if ($canModify): ?>
                        <a href="<?= site_url('admin/articles/edit/' . $article['id']) ?>">Edit</a>
                    <?php endif; ?>

                    <?php if ($canSubmit): ?>
                        <form class="inline-form" method="post" action="<?= site_url('admin/articles/submit/' . $article['id']) ?>">
                            <?= csrf_field() ?>
                            <button type="submit">Submit for Review</button>
                        </form>
                    <?php endif; ?>

                    <?php if (in_array($role, ['Admin', 'Editor'], true) && $article['status'] === 'Submitted'): ?>
                        <a href="<?= site_url('admin/review') ?>">Review</a>
                    <?php endif; ?>

                    <?php if ($canModify): ?>
                        <form class="inline-form" method="post" action="<?= site_url('admin/articles/delete/' . $article['id']) ?>" onsubmit="return confirm('Delete this article?');">
                            <?= csrf_field() ?>
                            <button type="submit">Delete</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?= $pager->links('default', 'plain') ?>
<?php endif; ?>
