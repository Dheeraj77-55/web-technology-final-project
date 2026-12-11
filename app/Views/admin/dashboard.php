<h1>Dashboard</h1>

<p>Welcome, <strong><?= esc(session()->get('user_name')) ?></strong>. Your role is: <strong><?= esc($role) ?></strong>.</p>

<h2>Article Summary <?= $role === 'Author' ? '(Your Articles)' : '(All Articles)' ?></h2>
<table>
    <tr>
        <th>Status</th>
        <th>Count</th>
    </tr>
    <tr>
        <td>Draft</td>
        <td><?= esc($counts['Draft']) ?></td>
    </tr>
    <tr>
        <td>Submitted (Waiting Review)</td>
        <td><?= esc($counts['Submitted']) ?></td>
    </tr>
    <tr>
        <td>Published</td>
        <td><?= esc($counts['Published']) ?></td>
    </tr>
    <tr>
        <td>Rejected</td>
        <td><?= esc($counts['Rejected']) ?></td>
    </tr>
</table>

<h2>Quick Links</h2>
<ul>
    <li><a href="<?= site_url('admin/articles') ?>">Manage Articles</a></li>
    <li><a href="<?= site_url('admin/articles/create') ?>">Add New Article</a></li>

    <?php if (in_array($role, ['Admin', 'Editor'], true)): ?>
        <li><a href="<?= site_url('admin/review') ?>">Review Submitted Articles (<?= esc($counts['Submitted']) ?>)</a></li>
    <?php endif; ?>

    <?php if ($role === 'Admin'): ?>
        <li><a href="<?= site_url('admin/categories') ?>">Manage Categories (<?= esc($totalCategories) ?>)</a></li>
        <li><a href="<?= site_url('admin/users') ?>">Manage Users (<?= esc($totalUsers) ?>)</a></li>
    <?php endif; ?>
</ul>
