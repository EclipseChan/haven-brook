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

$stmt = $pdo->query("SELECT res.*, r.name AS room_name, u.name AS user_name FROM reservations res JOIN rooms r ON res.room_id = r.id JOIN users u ON res.user_id = u.id ORDER BY field(res.status, 'pending', 'approved', 'declined', 'cancelled'), res.date, res.start_time");
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stats = ['Pending Requests' => 0, 'Approved Bookings' => 0, 'Total Reservations' => count($reservations)];
$roomCount = (int) $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
$userCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$bookingsToday = 0;
$today = date('Y-m-d');
$months = array_fill(1, 12, 0);
$year = date('Y');
foreach ($reservations as $res) {
    if ($res['status'] === 'pending') {
        $stats['Pending Requests']++;
    }
    if ($res['status'] === 'approved') {
        $stats['Approved Bookings']++;
        $bookingsToday += (int) ($res['date'] === $today);
        if (substr($res['date'], 0, 4) === $year) {
            $months[(int) substr($res['date'], 5, 2)]++;
        }
    }
}
$maxBookings = max(1, max($months));
$base = '../';
$pageTitle = 'Admin Reservation Dashboard';
$section = 'admin';
include '../header.php';
?>
<div class="section-heading admin-heading">
    <h1>Admin Reservation Dashboard</h1>
    <a href="rooms.php">Manage Rooms</a>
</div>
<dl class="stats">
    <?php foreach ($stats as $label => $value): ?>
        <div class="stat"><dt><?= e($label) ?></dt><dd><?= $value ?></dd></div>
    <?php endforeach; ?>
</dl>
<p class="muted admin-summary"><?= $roomCount ?> rooms · <?= $userCount ?> registered users · <?= $bookingsToday ?> approved for today</p>
<section class="card">
    <h2>Approved Bookings in <?= e($year) ?></h2>
    <ul class="chart" aria-label="Approved bookings by month">
        <?php foreach ($months as $month => $count): ?>
            <?php $label = date('M', mktime(0, 0, 0, $month, 1)); ?>
            <li>
                <span class="chart-bar" aria-hidden="true" title="<?= e($label . ': ' . $count) ?>"
                    style="--bar: <?= round(100 * $count / $maxBookings) ?>%"></span>
                <span><?= e($label) ?><span class="sr-only">: <?= $count ?> approved</span></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
    <?php if ($message): ?>
        <p class="alert alert-success"><?= e($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <p>No reservations found.</p>
    <?php else: ?>
        <div class="card table-wrap">
        <table>
            <tr>
                <th>Booking Name</th>
                <th>Venue</th>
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
                    <td><span class="status <?= e($res['status']) ?>"><?= e(ucfirst($res['status'])) ?></span></td>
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
