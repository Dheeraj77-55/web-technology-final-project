<h1>Add Category</h1>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('admin/categories/store') ?>">
    <?= csrf_field() ?>
    <p>
        <label for="name">Category Name:</label><br>
        <input type="text" id="name" name="name" value="<?= esc(old('name')) ?>" required>
    </p>
    <p>
        <button type="submit">Save Category</button>
        <a href="<?= site_url('admin/categories') ?>">Cancel</a>
    </p>
</form>
