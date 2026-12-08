<?php
require 'config.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$room_id = (int)($_GET['room_id'] ?? $_POST['room_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$room_id]);
$room = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    header('Location: browse.php');
    exit;
}

$error = '';
$date = '';
$start = '';
$end = '';
$purpose = '';

function valid_time($t) {
    return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $t) === 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = trim($_POST['date'] ?? '');
    $start = trim($_POST['start_time'] ?? '');
    $end = trim($_POST['end_time'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');

    $d = DateTime::createFromFormat('Y-m-d', $date);
    $validDate = $d && $d->format('Y-m-d') === $date;

    if ($date === '' || $start === '' || $end === '') {
        $error = 'Please fill in the date and time.';
    } else if (!$validDate || !valid_time($start) || !valid_time($end)) {
        $error = 'Invalid date or time format.';
    } else if ($date < date('Y-m-d')) {
        $error = 'You cannot book a date in the past.';
    } elseif ($date === date('Y-m-d') && $start < date('H:i')) {
        $error = 'You cannot book a time that has already passed.';
    } elseif ($end <= $start) {
        $error = 'End time must be after start time.';
    } elseif (strlen($purpose) > 255) {
        $error = 'Purpose must be 255 characters or fewer.';
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE room_id = ? AND date = ? AND status IN ('pending', 'approved') AND ? < end_time AND ? > start_time");
        $check->execute([$room_id, $date, $start, $end]);

        if ($check->fetchColumn() > 0) {
            $error = 'This time slot is currently booked.';
        } else {
            $insert = $pdo->prepare("INSERT INTO reservations (user_id, room_id, date, start_time, end_time, purpose, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $insert->execute([$_SESSION['user']['id'], $room_id, $date, $start, $end, $purpose]);
            header('Location: booking_confirmation.php?id=' . (int) $pdo->lastInsertId());
            exit;
        }
    }
}
<<<<<<< HEAD
=======

$taken = $pdo->prepare("SELECT date, start_time, end_time, status FROM reservations WHERE room_id = ? AND status IN ('pending', 'approved') AND (date > ? OR (date = ? AND end_time > ?)) ORDER BY date, start_time LIMIT 20");
$taken->execute([$room_id, date('Y-m-d'), date('Y-m-d'), date('H:i:s')]);
$takenSlots = $taken->fetchAll(PDO::FETCH_ASSOC);

>>>>>>> origin/new-version
$pageTitle = 'Book ' . $room['name'];
$section = 'browse';
include 'header.php';
$type = room_icon($room['type']);
?>
<a class="back-link" href="browse.php?type=<?= $type ?>">← Back</a>
<h1><?= e($pageTitle) ?></h1>
<?php if ($error): ?>
    <p class="alert alert-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
<div class="card">
    <div class="room-preview">
        <div class="room-art <?= $type ?>"><?= icon($type === 'meeting' ? 'meeting-large' : 'study') ?></div>
        <div>
            <p>Seats: <?= (int) $room['capacity'] ?></p>
            <?php foreach (array_filter(array_map('trim', explode(',', (string) $room['description']))) as $feature): ?>
                <p><?= e($feature) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
<<<<<<< HEAD
=======
    <div class="taken-slots">
        <h3>Taken Slots</h3>
        <?php if (!$takenSlots): ?>
            <p class="muted">No upcoming bookings. Every time slot is available.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($takenSlots as $slot): ?>
                    <li>
                        <span><?= e(date('D, M j, Y', strtotime($slot['date']))) ?> &middot; <?= e(booking_time($slot)) ?></span>
                        <span class="status"><?= $slot['status'] === 'approved' ? 'Booked' : 'Requested' ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

>>>>>>> origin/new-version
    <form method="post" class="form-stack">
        <input type="hidden" name="room_id" value="<?= $room_id ?>">
        <label>Select date<input type="date" name="date" value="<?= e($date) ?>" min="<?= date('Y-m-d') ?>" required></label>
        <div class="time-fields">
            <label>Start time<input type="time" name="start_time" value="<?= e($start) ?>" required></label>
            <label>End time<input type="time" name="end_time" value="<?= e($end) ?>" required></label>
        </div>
        <label>Add notes (optional)<input name="purpose" value="<?= e($purpose) ?>" maxlength="255" placeholder="e.g. Meeting with team..."></label>
        <button>Confirm Reservation</button>
    </form>
</div>
<?php include 'footer.php'; ?>
