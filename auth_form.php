<?php
$section = isset($name) ? 'register' : 'login';
$register = $section === 'register';
$pageTitle = $register ? 'Sign Up' : 'Log In';
include 'header.php';
?>
<h1 class="sr-only"><?= e($pageTitle) ?></h1>
<?php if (!$register && isset($_GET['registered'])): ?>
    <p class="alert alert-success" role="status">Account created. Please log in.</p>
<?php endif; ?>
<?php if ($error): ?>
    <p class="alert alert-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" class="form-stack">
    <?php if ($register): ?>
        <label>Full name<input name="name" value="<?= e($name) ?>" autocomplete="name" maxlength="100" required></label>
    <?php endif; ?>
    <label>Email address<input name="email" type="email" value="<?= e($email) ?>" autocomplete="email" maxlength="150" required></label>
    <label>Password<input name="password" type="password" autocomplete="<?= $register ? 'new-password' : 'current-password' ?>"
        <?= $register ? 'minlength="6"' : '' ?> required></label>
    <button><?= $register ? 'Create account' : 'Log In' ?></button>
</form>
<?php include 'footer.php'; ?>
