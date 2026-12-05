<?php
require '../config.php';

if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

$name = '';
$type = 'Meeting';
$capacity = '';
$description = '';

if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
    $stmt->execute([$id]);
    $room = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$room) {
        header('Location: rooms.php');
        exit;
    }
    $name = $room['name'];
    $type = $room['type'];
    $capacity = $room['capacity'];
    $description = $room['description'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $type = $_POST['type'] ?? '';
    $capacity = $_POST['capacity'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if ($name === '' || strlen($name) > 100) {
        $error = 'Room name is required. (100 characters only)';
    } elseif (!in_array($type, ['Meeting', 'Study'])) {
        $error = 'Select valid room type.';
    } elseif (!ctype_digit((string)$capacity) || (int)$capacity < 1 || (int)$capacity > 500) {
        $error = 'Capacity must be whole number between 1 and 500.';
    } else {
        if ($id > 0) {
            $exists = $pdo->prepare("SELECT id FROM rooms WHERE id = ?");
            $exists->execute([$id]);
            if (!$exists->fetch()) {
                header('Location: rooms.php');
                exit;
            }

            $save = $pdo->prepare("UPDATE rooms SET name = ?, type = ?, capacity = ?, description = ? WHERE id = ?");
            $save->execute([$name, $type, (int)$capacity, $description, $id]);
            header('Location: rooms.php?msg=updated');
        } else {
            $save = $pdo->prepare("INSERT INTO rooms (name, type, capacity, description) VALUES (?, ?, ?, ?)");
            $save->execute([$name, $type, (int)$capacity, $description]);
            header('Location: rooms.php?msg=added');
        }
        exit;
    }
}
?>
<?php $base = '../'; $section = 'admin'; $pageTitle = $id > 0 ? 'Edit Room' : 'Add Room'; include '../header.php'; ?>
    <p><a href="rooms.php">&larr; Back to rooms</a></p>
    <h1><?= $id > 0 ? 'Edit Room' : 'Add a new room' ?></h1>

    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <p>Name<br><input name="name" maxlength="100" value="<?= e($name) ?>" required></p>
        <p>Type<br>
            <select name="type">
                <option value="Meeting" <?= $type === 'Meeting' ? 'selected' : ''?>>Meeting</option>
                <option value="Study" <?= $type === 'Study' ? 'selected' : ''?>>Study</option>
            </select>
        </p>
        <p>Capacity<br><input type="number" name="capacity" min="1" max="500" value="<?= e($capacity) ?>" required></p>
        <p>Description<br><textarea name = "description" rows="3" cols="40"><?= e($description) ?></textarea></p>
        <button><?= $id > 0 ? 'Save Changes' : 'Add Room' ?></button>
    </form>
<?php include '../footer.php'; ?>
