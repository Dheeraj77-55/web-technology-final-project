<h1>Editor Review Queue</h1>

<p>Articles below have been submitted by authors and are waiting for approval or rejection.</p>

<?php if (empty($articles)): ?>
    <p>No articles are currently waiting for review.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Author</th>
            <th>Submitted At</th>
            <th>Preview</th>
            <th>Decision</th>
        </tr>
        <?php foreach ($articles as $article): ?>
            <tr>
                <td><?= esc($article['id']) ?></td>
                <td><?= esc($article['title']) ?></td>
                <td><?= esc($article['category_name'] ?? 'Uncategorized') ?></td>
                <td><?= esc($article['author_name'] ?? 'Unknown') ?></td>
                <td><?= esc($article['updated_at']) ?></td>
                <td><a href="<?= site_url('article/' . $article['id']) ?>">Preview</a></td>
                <td>
                    <form class="inline-form" method="post" action="<?= site_url('admin/articles/publish/' . $article['id']) ?>">
                        <?= csrf_field() ?>
                        <button type="submit">Approve &amp; Publish</button>
                    </form>
                    <br><br>
                    <form class="inline-form" method="post" action="<?= site_url('admin/articles/reject/' . $article['id']) ?>">
                        <?= csrf_field() ?>
                        <input type="text" name="review_note" placeholder="Reason for rejection" size="22">
                        <button type="submit">Reject</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?= $pager->links('default', 'plain') ?>
<?php endif; ?>
