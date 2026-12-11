<h1>Add News Article</h1>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('admin/articles/store') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <p>
        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" size="60" value="<?= esc(old('title')) ?>" required>
    </p>

    <p>
        <label for="category_id">Category:</label><br>
        <select id="category_id" name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= esc($cat['id']) ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="summary">Summary (optional):</label><br>
        <textarea id="summary" name="summary" rows="3" cols="60"><?= esc(old('summary')) ?></textarea>
    </p>

    <p>
        <label for="content">Content:</label><br>
        <textarea id="content" name="content" rows="8" cols="60" required><?= esc(old('content')) ?></textarea>
    </p>

    <p>
        <label for="image">Image (JPG, PNG, GIF, WEBP, max 2MB):</label><br>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
    </p>

    <p>
        <label for="status">Save As:</label><br>
        <select id="status" name="status">
            <option value="Draft" <?= old('status') === 'Draft' ? 'selected' : '' ?>>Draft</option>
            <option value="Submitted" <?= old('status') === 'Submitted' ? 'selected' : '' ?>>Submit for Review</option>
            <?php if ($role === 'Admin'): ?>
                <option value="Published" <?= old('status') === 'Published' ? 'selected' : '' ?>>Published</option>
            <?php endif; ?>
        </select>
    </p>

    <p>
        <button type="submit">Save Article</button>
        <a href="<?= site_url('admin/articles') ?>">Cancel</a>
    </p>
</form>
