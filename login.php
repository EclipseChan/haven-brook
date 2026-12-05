<?php
require 'config.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute(([$email]));
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'role' => $user['role']
        ];
        if ($user['role'] === 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: index.php');
        }
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<?php $pageTitle = 'Login'; include 'header.php'; ?>
    <h1>Login</h1>
    <?php if (isset($_GET['registered'])): ?><p class="alert alert-success">Account created. Please log in.</p><?php endif; ?>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <p>Email<br><input name="email" type="email" value="<?= e($email) ?>" required></p>
        <p>Password<br><input name="password" type="password" required></p>
        <button>Login</button>
    </form>
    <p>No account yet? <a href="register.php">Register!</a></p>
<?php include 'footer.php'; ?>
