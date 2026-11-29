<?php
require '../config.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reservation_id'], $_POST['action'])) {
    $statuses = ['approve' => 'approved', 'decline' => 'declined'];

    if (isset($statuses[$_POST['action']])) {
        $update = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ? AND status = 'pending'");
        $update->execute([$statuses[$_POST['action']], (int)$_POST['reservation_id']]);

        if ($update->rowCount() > 0) {
            $message = 'Reservation ' . $statuses[$_POST['action']] . '.';
        } else {
            $error = 'That reservation is no longer pending (It may have been cancelled).';
        }
    }
}

$stats = [
    'Total Rooms' => $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn(),
    'Registered Users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
    'Pending Requests' => $pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn(),
    'Approved Bookings' => $pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'approved'")->fetchColumn(),
    'Bookings today' => $pdo->query("SELECT COUNT(*) FROM reservations WHERE date = CURDATE() AND status = 'approved'")->fetchColumn(),
];

$stmt = $pdo->query("SELECT res.*, r.name AS room_name, u.name AS user_name FROM reservations res JOIN rooms r ON res.room_id = r.id JOIN users u ON res.user_id = u.id ORDER BY field(res.status, 'pending', 'approved', 'declined', 'cancelled'), res.date, res.start_time");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php $base = '../'; $pageTitle = 'Manage Reservations'; include '../header.php'; ?>
    <h1>Manage Reservations</h1>

    <div class="table-wrap">
    <table>
        <tr>
            <?php foreach ($stats as $label => $value): ?>
                <th><?= e($label) ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach($stats as $value): ?>
                <td style="text-align:center"><strong><?= (int)$value ?></strong></td>
            <?php endforeach; ?>
        </tr>
    </table>
    </div>
    <br>

    <?php if ($message): ?>
        <p class="alert alert-success"><?= e($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <p>No reservations found.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <tr>
                <th>User</th>
                <th>Room</th>
                <th>Date</th>
                <th>Time</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($reservations as $res): ?>
                <tr>
                    <td><?= e($res['user_name']) ?></td>
                    <td><?= e($res['room_name']) ?></td>
                    <td><?= e($res['date']) ?></td>
                    <td><?= e(substr($res['start_time'], 0, 5)) ?> - <?= e(substr($res['end_time'], 0, 5)) ?></td>
                    <td><?= e($res['purpose']) ?></td>
                    <td><?= e(ucfirst($res['status'])) ?></td>
                    <td>
                        <?php if ($res['status'] === 'pending'): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="reservation_id" value="<?= (int)$res['id'] ?>">
                                <button name="action" value="approve">Approve</button>
                                <button name="action" value="decline">Decline</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        </div>
    <?php endif; ?>
<?php include '../footer.php'; ?>