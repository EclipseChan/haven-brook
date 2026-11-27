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
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? '';
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';
    $purpose = trim($_POST['purpose'] ?? '');

    if ($date === '' || $start === '' || $end === '') {
        $error = 'Please fill in the date and time.';
    } else if ($date < date('Y-m-d')) {
        $error = 'You cannot book a date in the past.';
    } else if ($end <= $start) {
        $error = 'End time must be after start time.';
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE room_id = ? AND date = ? AND status IN ('pending', 'approved') AND ? < end_time AND ? > start_time");
        $check->execute([$room_id, $date, $start, $end]);

        if ($check->fetchColumn() > 0) {
            $error = 'This time slot is currently booked.';
        } else {
            $insert = $pdo->prepare("INSERT INTO reservations (user_id, room_id, date, start_time, end_time, purpose, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $insert->execute([$_SESSION['user']['id'], $room_id, $date, $start, $end, $purpose]);
            $success = 'Reservation request submitted successfully.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>Room Reservation - Haven Brook</title></head>
<body>
    <p><a href="index.php">Back to Room List</a></p>
    <h1>Reserve Room: <?= e($room['name']) ?></h1>
    <?php if ($error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p style="color: green;"><?= e($success) ?></p>
        <p><a href="my_reservations.php">View My Reservations</a></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="room_id" value="<?= e($room_id) ?>">
        <p>Date<br><input type="date" name="date" min="<?= date('Y-m-d') ?>" required></p>
        <p>Start Time<br><input type="time" name="start_time" required></p>
        <p>End Time<br><input type="time" name="end_time" required></p>
        <p>Purpose (Optional)<br><input type="text" name="purpose" maxLength="255"></p>
        <button>Submit Reservation Request</button>
    </form>
</body>
</html>