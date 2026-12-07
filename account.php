<?php
require 'config.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$query = $pdo->prepare('SELECT name, email FROM users WHERE id = ?');
$query->execute([$_SESSION['user']['id']]);
$profile = $query->fetch(PDO::FETCH_ASSOC);
if (!$profile) {
    header('Location: logout.php');
    exit;
}
$pageTitle = 'Account';
$section = 'account';
include 'header.php';
?>
<h1>Account</h1>
<dl class="card profile">
    <dt>Name</dt><dd><?= e($profile['name']) ?></dd>
    <dt>Email address</dt><dd><?= e($profile['email']) ?></dd>
</dl>
<?php include 'footer.php'; ?>
