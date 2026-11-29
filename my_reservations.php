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

$stmt = $pdo->prepare("SELECT res.*, r.name AS room_name FROM reservations res JOIN rooms r ON res.room_id = r.id WHERE res.user_id = ? ORDER BY res.date DESC, res.start_time DESC");
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php $pageTitle = 'My Reservations'; include 'header.php'; ?>
    <h1>My Reservations</h1>

    <?php if ($message): ?>
        <p class="alert alert-success"><?= e($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <p>You have no reservations as of now.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <tr>
                <th>Room</th>
                <th>Date</th>
                <th>Time</th>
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
        </div>
    <?php endif; ?>
<?php include 'footer.php'; ?>