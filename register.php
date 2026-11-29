<?php
require 'config.php';
$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($name) > 100 || strlen($email) > 150) {
        $error = 'Name must be 100 characters or fewer, and Email must be 150 characters or fewer.';     
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'That email is currently registered and in use.';
        } else {
            try {
                $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                header('Location: login.php?registered=1');
                exit;
            } catch (PDOException $ex) {
                $error = $ex->getCode() === '23000' ? 'That email is already registered.' : 'Something went wrong. Please try again.';
            }
        }
    }
}
?>
<?php $pageTitle = 'Registration'; include 'header.php'; ?>
    <h1>Register an account today!</h1>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="POST">
        <p>Name<br><input name="name" required></p>
        <p>Email<br><input name="email" type="email" required></p>
        <p>Password (at least 6 characters long)<br><input name="password" type="password" required></p>
        <button>Register</button>
    </form>
    <P>Already have an account? <a href="login.php">Login here!</a></p>
<?php include 'footer.php'; ?>