<?php
require 'config.php';
$rooms = $pdo->query("SELECT * FROM rooms ORDER BY type, name")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php $pageTitle = 'Rooms'; include 'header.php'; ?>
        <h1>Haven Brook</h1>
        <p>Book a meeting room or a study room for what you need.</p>

        <h2>Available Rooms</h2>
        <?php foreach ($rooms as $room): ?>
            <div class="card">
                <h3><?= e($room['name']) ?> (<?= e($room['type']) ?>)</h3>
                <p>Capacity: <?= (int)$room['capacity'] ?> people</p>
                <p><?= e($room['description']) ?></p>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a href="reserve.php?room_id=<?= (int)$room['id'] ?>">Reserve this room</a>
                <?php else: ?>
                    <a href="login.php">Login to reserve this room</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
<?php include 'footer.php'; ?>