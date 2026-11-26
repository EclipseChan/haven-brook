<?php
require 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Please fill in all required fields. Password must be at least 6 characters long.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'That email is current registered and in use.';
        } else {
            $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>Registration - Haven Brook</title></head>
<body>
    <h1>Register an account today!</h1>
    <?php if ($error): ?><p style="color: red"><?= e($error) ?></p><?php endif; ?>
    <form method="POST">
        <p>Name<br><input name="name" required></p>
        <p>Email<br><input name="email" type="email" required></p>
        <p>Password<br><input name="password" type="password" required></p>
        <button>Register</button>
    </form>
    <P>Already have an account? <a href="login.php">Why are you still here?</a></p>
</body>
</html>