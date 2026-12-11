<h1>Edit User</h1>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('admin/users/update/' . $user['id']) ?>">
    <?= csrf_field() ?>
    <p>
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" value="<?= esc(old('name', $user['name'])) ?>" required>
    </p>
    <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" required>
    </p>
    <p>
        <label for="password">New Password (leave blank to keep existing):</label><br>
        <input type="password" id="password" name="password">
    </p>
    <p>
        <label for="role">Role:</label><br>
        <select id="role" name="role" required>
            <?php $selectedRole = old('role', $user['role']); ?>
            <?php foreach (['Reader', 'Author', 'Editor', 'Admin'] as $r): ?>
                <option value="<?= esc($r) ?>" <?= $selectedRole === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <button type="submit">Update User</button>
        <a href="<?= site_url('admin/users') ?>">Cancel</a>
    </p>
</form>
