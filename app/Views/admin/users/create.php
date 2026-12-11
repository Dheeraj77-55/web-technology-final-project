<h1>Add User</h1>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('admin/users/store') ?>">
    <?= csrf_field() ?>
    <p>
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" value="<?= esc(old('name')) ?>" required>
    </p>
    <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>
    </p>
    <p>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required>
    </p>
    <p>
        <label for="role">Role:</label><br>
        <select id="role" name="role" required>
            <?php foreach (['Reader', 'Author', 'Editor', 'Admin'] as $r): ?>
                <option value="<?= esc($r) ?>" <?= old('role') === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <button type="submit">Save User</button>
        <a href="<?= site_url('admin/users') ?>">Cancel</a>
    </p>
</form>
