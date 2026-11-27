<?php
require 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([trim($_POST['email'])]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['password'], $user['password'])) {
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
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>Login - Haven Brook</title></head>
<body>
    <h1>Login to your account</h1>
    <?php if (isset($_GET['registered'])): ?><p style="color: green">Account created. Please log in.</p><?php endif; ?>
    <?php if ($error): ?><p style="color: red"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <p>Email<br><input name="email" type="email" required></p>
        <p>Password<br><input name="password" type="password" required></p>
        <button>Login</button>
    </form>
    <p>No account yet? <a href="register.php">Get out, now.</a></p>
</body>
</html>