<?php
require 'config.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = '';
$error = '';

if (isset($_GET['booked'])) {
    $message = 'Reservation request submitted successfully. It is now pending approval.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved')");
    $cancel->execute([(int)$_POST['cancel_id'], $user_id]);

    if ($cancel->rowCount() > 0) {
        $message = 'Reservation cancelled.';
    } else {
        $error = 'Could not cancel reservation';
    }
}

$tabs = ['upcoming' => 'Upcoming', 'past' => 'Past', 'cancelled' => 'Cancelled'];
$requestedTab = (string) ($_GET['tab'] ?? '');
$tab = isset($tabs[$requestedTab]) ? $requestedTab : 'upcoming';
$stmt = $pdo->prepare("SELECT res.*, r.name AS room_name, r.type FROM reservations res
    JOIN rooms r ON res.room_id = r.id WHERE res.user_id = ?
    ORDER BY res.date DESC, res.start_time DESC");
$stmt->execute([$user_id]);
$now = date('Y-m-d H:i:s');
$groups = ['upcoming' => [], 'past' => [], 'cancelled' => []];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $booking) {
    if (in_array($booking['status'], ['cancelled', 'declined'], true)) {
        $groups['cancelled'][] = $booking;
    } elseif ($booking['date'] . ' ' . $booking['end_time'] <= $now) {
        $groups['past'][] = $booking;
    } else {
        $groups['upcoming'][] = $booking;
    }
}
$groups['upcoming'] = array_reverse($groups['upcoming']);
$allowCancellation = $tab === 'upcoming';
$showPurpose = true;
$pageTitle = 'My Bookings';
$section = 'bookings';
include 'header.php';
?>
<h1>My Bookings</h1>
<nav class="pills" aria-label="Booking status">
    <?php foreach ($tabs as $key => $label): ?>
        <a href="?tab=<?= $key ?>" <?= $tab === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
<?php if ($message): ?>
    <p class="alert alert-success" role="status"><?= e($message) ?></p>
<?php endif; ?>
<?php if ($error): ?>
    <p class="alert alert-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
<?php if (!$groups[$tab]): ?>
    <p class="card muted">No <?= e(strtolower($tabs[$tab])) ?> bookings.</p>
<?php endif; ?>
<?php foreach ($groups[$tab] as $booking): ?>
    <?php include 'booking_card.php'; ?>
<?php endforeach; ?>
<?php include 'footer.php'; ?>
