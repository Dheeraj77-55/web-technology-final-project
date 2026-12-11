<h1>Manage Users</h1>

<p><a href="<?= site_url('admin/users/create') ?>">+ Add New User</a></p>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Created</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= esc($user['id']) ?></td>
            <td><?= esc($user['name']) ?></td>
            <td><?= esc($user['email']) ?></td>
            <td><?= esc($user['role']) ?></td>
            <td><?= esc($user['created_at']) ?></td>
            <td>
                <a href="<?= site_url('admin/users/edit/' . $user['id']) ?>">Edit</a>
                <?php if ((int) session()->get('user_id') !== (int) $user['id']): ?>
                    <form class="inline-form" method="post" action="<?= site_url('admin/users/delete/' . $user['id']) ?>" onsubmit="return confirm('Delete this user?');">
                        <?= csrf_field() ?>
                        <button type="submit">Delete</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
