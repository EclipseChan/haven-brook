<?php
require '../config.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    $count = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE room_id = ?");
    $count->execute([$id]);

    if ($count->fetchColumn() > 0) {
        $error = 'This room cannot be deleted because it has a reservation on it (Including declined or cancelled ones).';
    } else {
        $delete = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
        $delete->execute([$id]);

        if ($delete->rowCount() > 0) {
            $message = 'Room deleted.';
        } else {
            $error = 'Room not found.';
        }
    }
}

$messages = ['added' => 'Room added.', 'updated' => 'Room updated.'];
if (isset($_GET['msg'], $messages[$_GET['msg']])) {
    $message = $messages[$_GET['msg']];
}

$rooms = $pdo->query("SELECT r.*, (SELECT COUNT(*) FROM reservations WHERE room_id = r.id) AS total_reservations 
FROM rooms r ORDER BY r.type, r.name")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php $base = '../'; $section = 'admin'; $pageTitle = 'Manage Rooms'; include '../header.php'; ?>
    <h1>Manage Rooms</h1>
    <p><a href="room_form.php">+ Add a new room</a></p>

        <?php if ($message): ?><p class="alert alert-success"><?= e($message)?></p><?php endif; ?>
        <?php if ($error): ?><p class="alert alert-error"><?= e($error)?></p><?php endif; ?>

        <?php if(empty($rooms)): ?>
            <p>No rooms as of now.</p>
        <?php else: ?>
            <div class="table-wrap">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>Description</th>
                    <th>Reservations</th>
                    <th>Actions</th>
                </tr>
                <?php foreach($rooms as $room): ?>
                    <tr>
                        <td><?= e($room['name']) ?></td>
                        <td><?= e($room['type']) ?></td>
                        <td><?= (int)($room['capacity']) ?></td>
                        <td><?= e($room['description']) ?></td>
                        <td><?= (int)($room['total_reservations']) ?></td>
                        <td>
                            <a href="room_form.php?id=<?= (int)$room['id']?>">Edit</a>
                            <form method="post" style="display:inline" onsubmit="return confirm('Delete this room?');">
                                <input type="hidden" name="delete_id" value="<?= (int)$room['id'] ?>">
                                <button>Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            </div>
        <?php endif; ?>
<?php include '../footer.php'; ?>
