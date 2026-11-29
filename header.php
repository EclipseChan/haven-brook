<?php
$base = $base ?? '';
$pageTitle = $pageTitle ?? 'Haven Brook';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - Haven Brook</title>
    <link rel="stylesheet" href="<?= $base ?>style.css">
</head>
<body>
<header class="site-header">
    <a class="logo" href="<?= $base ?>index.php">Haven Brook</a>
    <nav class="site-nav">
        <?php if (!empty($_SESSION['user'])): ?>
            <a href="<?= $base ?>index.php">Rooms</a>
            <a href="<?= $base ?>my_reservations.php">My Reservations</a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="<?= $base ?>admin/index.php">Reservations (Admin)</a>
                <a href="<?= $base ?>admin/rooms.php">Manage Rooms</a>
            <?php endif; ?>
            <a href="<?= $base ?>logout.php">Logout (<?= e($_SESSION['user']['name']) ?>)</a>
        <?php else: ?>
            <a href="<?= $base ?>index.php">Rooms</a>
            <a href="<?= $base ?>login.php">Login</a>
            <a href="<?= $base ?>register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">