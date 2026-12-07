<?php
require_once __DIR__ . '/ui.php';
$base = $base ?? '';
$pageTitle = $pageTitle ?? 'Haven Brook';
$section = $section ?? '';
$auth = in_array($section, ['login', 'register'], true);
$user = $_SESSION['user'] ?? null;
$navigation = ['home' => ['Home', 'index.php'], 'browse' => ['Browse', 'browse.php']];
if ($user) {
    $navigation['bookings'] = ['My Bookings', 'my_reservations.php'];
    if ($user['role'] === 'admin') {
        $navigation['admin'] = ['Admin', 'admin/index.php'];
    }
    $navigation['account'] = ['Account', 'account.php'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · Haven Brook</title>
    <link rel="stylesheet" href="<?= $base ?>style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body class="<?= $auth ? 'auth-page' : 'app-page' ?>">
<div class="<?= $auth ? 'auth-shell' : 'app-shell' ?>">
<?php if ($auth): ?>
    <aside class="auth-brand">
        <a class="auth-emblem" href="index.php" aria-label="Haven Brook Home"><?= icon('auth') ?></a>
        <p class="auth-title">Haven Brook</p>
        <p>Book. Study. Meet.</p>
    </aside>
    <main class="auth-main">
        <nav class="auth-tabs" aria-label="Account access">
            <a href="login.php" <?= $section === 'login' ? 'aria-current="page"' : '' ?>>Log In</a>
            <a href="register.php" <?= $section === 'register' ? 'aria-current="page"' : '' ?>>Sign Up</a>
        </nav>
<?php else: ?>
    <aside class="sidebar">
        <a class="logo" href="<?= $base ?>index.php"><span class="logo-emblem"><?= icon('brand') ?></span><span class="logo-wordmark">Haven Brook</span></a>
        <nav class="site-nav" aria-label="Main navigation">
            <?php foreach ($navigation as $key => [$label, $path]): ?>
                <a href="<?= $base . $path ?>" <?= $section === $key ? 'aria-current="page"' : '' ?>>
                    <?= icon($key) ?><?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-end">
            <?php if ($user): ?>
                <a href="<?= $base ?>logout.php"><?= icon('logout') ?>Log Out</a>
            <?php else: ?>
                <a href="<?= $base ?>login.php"><?= icon('account') ?>Log In</a>
            <?php endif; ?>
        </div>
    </aside>
    <main class="container">
<?php endif; ?>
