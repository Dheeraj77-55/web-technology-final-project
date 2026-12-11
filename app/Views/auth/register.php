<h1>Create Account</h1>

<p>Register as a Reader</p>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('register') ?>">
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
        <label for="password">Password (min 6 characters):</label><br>
        <input type="password" id="password" name="password" required>
    </p>
    <p>
        <label for="confirm_password">Confirm Password:</label><br>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </p>
    <p>
        <button type="submit">Create Account</button>
    </p>
</form>

<p>Already have an account? <a href="<?= site_url('login') ?>">Login</a></p>
