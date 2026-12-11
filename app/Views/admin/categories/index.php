<h1>Manage Categories</h1>

<p><a href="<?= site_url('admin/categories/create') ?>">+ Add New Category</a></p>

<?php if (empty($categories)): ?>
    <p>No categories found.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= esc($category['id']) ?></td>
                <td><?= esc($category['name']) ?></td>
                <td>
                    <a href="<?= site_url('admin/categories/edit/' . $category['id']) ?>">Edit</a>
                    <form class="inline-form" method="post" action="<?= site_url('admin/categories/delete/' . $category['id']) ?>" onsubmit="return confirm('Delete this category?');">
                        <?= csrf_field() ?>
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
