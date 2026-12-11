<h1>Edit Category</h1>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('admin/categories/update/' . $category['id']) ?>">
    <?= csrf_field() ?>
    <p>
        <label for="name">Category Name:</label><br>
        <input type="text" id="name" name="name" value="<?= esc(old('name', $category['name'])) ?>" required>
    </p>
    <p>
        <button type="submit">Update Category</button>
        <a href="<?= site_url('admin/categories') ?>">Cancel</a>
    </p>
</form>
