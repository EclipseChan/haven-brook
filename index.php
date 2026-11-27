<?php
require 'config.php';
$rooms = $pdo->query("SELECT * FROM rooms ORDER BY type, name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Haven Brook</title>
    </head>
    <body>
        <p>
        <?php if (!empty($_SESSION['user'])): ?>
            Hello, <?= e($_SESSION['user']['name']) ?> |
             <a href="my_reservations.php">My Reservations</a> |
             <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="admin/index.php">Admin Panel</a> |
                 <?php endif; ?>
             <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a> | <a href="register.php">Register</a>
        <?php endif; ?>
        </p>
        <h1>Haven Brook</h1>
        <p>Book a meeting room or a study room for what you need.</p>

        <h2>Available Rooms</h2>
        <?php foreach ($rooms as $room): ?>
            <div>
                <h3><?= htmlspecialchars($room['name']) ?> (<?= htmlspecialchars($room['type']) ?>)</h3>
                <p><?= htmlspecialchars($room['description']) ?></p>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a href="reserve.php?room_id=<?= $room['id'] ?>">Reserve this room?</a>
                <?php else: ?>
                    <a href="login.php">Login to reserve this room</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </body>   
</html>