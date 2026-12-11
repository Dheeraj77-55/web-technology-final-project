<h1>Edit News Article</h1>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('admin/articles/update/' . $article['id']) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <p>
        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" size="60" value="<?= esc(old('title', $article['title'])) ?>" required>
    </p>

    <p>
        <label for="category_id">Category:</label><br>
        <select id="category_id" name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php $selectedCategory = old('category_id', $article['category_id']); ?>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= esc($cat['id']) ?>" <?= $selectedCategory == $cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="summary">Summary (optional):</label><br>
        <textarea id="summary" name="summary" rows="3" cols="60"><?= esc(old('summary', $article['summary'])) ?></textarea>
    </p>

    <p>
        <label for="content">Content:</label><br>
        <textarea id="content" name="content" rows="8" cols="60" required><?= esc(old('content', $article['content'])) ?></textarea>
    </p>

    <?php if (! empty($article['image'])): ?>
        <p>
            Current Image:<br>
            <img src="<?= base_url('uploads/articles/' . esc($article['image'])) ?>" alt="Current Image" width="150"><br>
            <label><input type="checkbox" name="remove_image" value="1"> Remove current image</label>
        </p>
    <?php endif; ?>

    <p>
        <label for="image">Upload New Image (optional, max 2MB):</label><br>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
    </p>

    <p>
        <label for="status">Status:</label><br>
        <?php $selectedStatus = old('status', $article['status']); ?>
        <select id="status" name="status">
            <option value="Draft" <?= $selectedStatus === 'Draft' ? 'selected' : '' ?>>Draft</option>
            <option value="Submitted" <?= $selectedStatus === 'Submitted' ? 'selected' : '' ?>>Submit for Review</option>
            <?php if ($role === 'Admin'): ?>
                <option value="Published" <?= $selectedStatus === 'Published' ? 'selected' : '' ?>>Published</option>
                <option value="Rejected" <?= $selectedStatus === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            <?php endif; ?>
        </select>
    </p>

    <p>
        <button type="submit">Update Article</button>
        <a href="<?= site_url('admin/articles') ?>">Cancel</a>
    </p>
</form>
