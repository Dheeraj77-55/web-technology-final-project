<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? esc($title) . ' - NewsHub' : 'NewsHub' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<div class="nav">
    <strong>NewsHub</strong> |
    <a href="<?= site_url('/') ?>">Home</a>

    <?php if (session()->get('isLoggedIn')): ?>
        <?php $role = session()->get('user_role'); ?>

        <?php if (in_array($role, ['Admin', 'Editor', 'Author'], true)): ?>
            | <a href="<?= site_url('admin') ?>">Dashboard</a>
            | <a href="<?= site_url('admin/articles') ?>">Articles</a>
        <?php endif; ?>

        <?php if (in_array($role, ['Admin', 'Editor'], true)): ?>
            | <a href="<?= site_url('admin/review') ?>">Review Queue</a>
        <?php endif; ?>

        <?php if ($role === 'Admin'): ?>
            | <a href="<?= site_url('admin/categories') ?>">Categories</a>
            | <a href="<?= site_url('admin/users') ?>">Users</a>
        <?php endif; ?>

        | Logged in as: <strong><?= esc(session()->get('user_name')) ?></strong> (<?= esc($role) ?>)
        | <a href="<?= site_url('logout') ?>">Logout</a>
    <?php else: ?>
        | <a href="<?= site_url('login') ?>">Login</a>
        | <a href="<?= site_url('register') ?>">Create Account</a>
    <?php endif; ?>
</div>
<hr>

<?php if (session()->getFlashdata('success')): ?>
    <p class="msg-success"><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p class="msg-error"><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>
