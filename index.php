<?php
require 'config.php';

$user = $_SESSION['user'] ?? null;
$upcoming = [];
if ($user) {
    $query = $pdo->prepare("SELECT res.*, r.name AS room_name, r.type FROM reservations res
        JOIN rooms r ON res.room_id = r.id
        WHERE res.user_id = ? AND res.status IN ('pending', 'approved')
        AND (res.date > ? OR (res.date = ? AND res.end_time > ?))
        ORDER BY res.date, res.start_time LIMIT 3");
    $today = date('Y-m-d');
    $query->execute([$user['id'], $today, $today, date('H:i:s')]);
    $upcoming = $query->fetchAll(PDO::FETCH_ASSOC);
}
$pageTitle = 'Home';
$section = 'home';
include 'header.php';
?>
<<<<<<< HEAD
<h1><?= $user ? 'Welcome back, ' . e($user['name']) . '!' : 'Welcome to RoomReserve' ?></h1>
=======
<h1><?= $user ? 'Welcome back, ' . e($user['name']) . '!' : 'Welcome to Haven Brook' ?></h1>
>>>>>>> origin/new-version
<p class="subtitle">What room would you like to reserve today?</p>

<div class="category-grid">
    <a class="card category" href="browse.php?type=meeting">
        <?= icon('meeting-category') ?>
        <h2>Meeting Rooms</h2>
        <p>For group discussions, meetings, and events.</p>
        <span class="category-arrow"><?= icon('arrow') ?></span>
    </a>
    <a class="card category" href="browse.php?type=study">
        <?= icon('study-category') ?>
        <h2>Study Rooms</h2>
        <p>A quiet space for focused studying.</p>
        <span class="category-arrow"><?= icon('arrow') ?></span>
    </a>
</div>

<?php if ($user): ?>
    <section>
        <div class="section-heading">
            <h2>Upcoming Reservations</h2>
            <a href="my_reservations.php">View All →</a>
        </div>
        <?php if (!$upcoming): ?>
            <p class="card muted">You have no upcoming reservations.</p>
        <?php endif; ?>
        <?php foreach ($upcoming as $booking): ?>
            <?php include 'booking_card.php'; ?>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php include 'footer.php'; ?>
