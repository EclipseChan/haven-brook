<?php
require 'config.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$query = $pdo->prepare('SELECT res.*, r.name AS room_name, r.type FROM reservations res
    JOIN rooms r ON res.room_id = r.id WHERE res.id = ? AND res.user_id = ?');
$query->execute([(int) ($_GET['id'] ?? 0), $_SESSION['user']['id']]);
$booking = $query->fetch(PDO::FETCH_ASSOC);
if (!$booking) {
    http_response_code(404);
} elseif (!in_array($booking['status'], ['pending', 'approved'], true)) {
    header('Location: my_reservations.php?tab=cancelled');
    exit;
}

$pageTitle = 'Reservation Details';
$section = 'bookings';
include 'header.php';
?>
<?php if ($booking): ?>
    <section class="card confirmation">
        <div class="confirmation-icon"><?= icon('confirmed') ?></div>
        <h1><?= $booking['status'] === 'pending' ? 'Reservation Requested!' : 'Reservation Confirmed!' ?></h1>
        <p class="muted"><?= $booking['status'] === 'pending'
            ? 'Your request was submitted and is pending approval.'
            : 'Your room has been booked successfully.' ?></p>
        <div class="confirmation-details">
            <div class="card booking-row">
                <div class="room-art <?= room_icon($booking['type']) ?>"><?= icon(room_icon($booking['type'])) ?></div>
                <div>
                    <h3><?= e($booking['room_name']) ?></h3>
                    <p class="muted"><?= e(date('M j, Y (D)', strtotime($booking['date']))) ?></p>
                    <p class="muted"><?= e(booking_time($booking)) ?></p>
                </div>
            </div>
        </div>
        <div class="confirmation-links">
            <a class="btn" href="my_reservations.php">View My Bookings</a>
            <a class="btn secondary" href="index.php">Back to Home</a>
        </div>
    </section>
<?php else: ?>
    <h1>Reservation unavailable</h1>
    <a href="my_reservations.php">View My Bookings</a>
<?php endif; ?>
<?php include 'footer.php'; ?>
