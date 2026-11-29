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
    header('Location: index.php');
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
            header('Location: my_reservations.php?booked=1');
            exit;
        }
    }
}
?>
<?php $pageTitle = 'Reserve a Room'; include 'header.php'; ?>
    <p><a href="index.php">Back to Room List</a></p>
    <h1>Reserve Room: <?= e($room['name']) ?></h1>
    <?php if ($error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="room_id" value="<?= e($room_id) ?>">
        <p>Date<br><input type="date" name="date" value="<?= e($date) ?>" min="<?= date('Y-m-d') ?>" required></p>
        <p>Start Time<br><input type="time" name="start_time" value="<?= e($start) ?>" required></p>
        <p>End Time<br><input type="time" name="end_time" value="<?= e($end) ?>" required></p>
        <p>Purpose (Optional)<br><input type="text" name="purpose" value="<?= e($purpose) ?>" maxLength="255"></p>
        <button>Submit Reservation Request</button>
    </form>
<?php include 'footer.php'; ?>