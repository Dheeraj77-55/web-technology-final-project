<h1>Login</h1>

<p>Login to your account</p>

<?= view('layouts/validation_errors') ?>

<form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" placeholder="Enter your email" required>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" required>
    <button type="submit">Login</button>
</form>

<p>Don't have an account? <a href="<?= site_url('register') ?>">Create Account</a></p>
