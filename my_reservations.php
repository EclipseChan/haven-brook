<?php
require 'config.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel = $pdo->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved')");
    $cancel->execute([$_POST['cancel_id'], $user_id]);

    if ($cancel->rowCount() > 0) {
        $message = 'Reservation cancelled.';
    }
}

$stmt = $pdo->prepare("SELECT res.*, r.name AS room_name FROM reservations res JOIN rooms r ON res.room_id = r.id WHERE res.user_id = ? ORDER BY res.date DESC, res.start_time DESC");
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>My Reservations - Haven Brook</title></head>
<body>
    <p><a href="index.php">Back to Room List</a></p>
    <h1>My Reservations</h1>

    <?php if ($message): ?>
        <p style="color: green;"><?= e($message) ?></p>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <p>You have no reservations as of now.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Room</th>
                <th>Date</th>
                <th>time</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($reservations as $res): ?>
                <tr>
                    <td><?= e($res['room_name']) ?></td>
                    <td><?= e($res['date']) ?></td>
                    <td><?= e(substr($res['start_time'], 0, 5)) ?> - <?= e(substr($res['end_time'], 0, 5)) ?></td>
                    <td><?= e($res['purpose']) ?></td>
                    <td><?= e(ucfirst($res['status'])) ?></td>
                    <td>
                        <?php if (in_array($res['status'], ['pending', 'approved'])): ?>
                            <form method="post" onsubmit="return confirm('Cancel this reservation?');">
                                <input type="hidden" name="cancel_id" value="<?= (int)$res['id'] ?>">
                                <button>Cancel</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>