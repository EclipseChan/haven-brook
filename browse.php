<?php
require 'config.php';

$type = ($_GET['type'] ?? '') === 'study' ? 'Study' : 'Meeting';
$search = trim((string) ($_GET['q'] ?? ''));
$query = $pdo->prepare("SELECT * FROM rooms WHERE LOWER(type) = LOWER(?)
    AND (? = '' OR LOCATE(LOWER(?), LOWER(CONCAT_WS(' ', name, description))) > 0)
    ORDER BY name");
$query->execute([$type, $search, $search]);
$rooms = $query->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Browse Rooms';
$section = 'browse';
include 'header.php';
?>
<h1>Browse Rooms</h1>
<p class="subtitle">Choose a space and reserve a time slot.</p>
<nav class="pills" aria-label="Room type">
    <?php foreach (['Meeting', 'Study'] as $category): ?>
        <a href="?<?= e(http_build_query(['type' => strtolower($category), 'q' => $search])) ?>"
            <?= $type === $category ? 'aria-current="page"' : '' ?>><?= e($category) ?> Rooms</a>
    <?php endforeach; ?>
</nav>
<form method="get" class="search">
    <input type="hidden" name="type" value="<?= strtolower($type) ?>">
    <input type="search" name="q" aria-label="Search rooms or features" placeholder="Search rooms or features" value="<?= e($search) ?>">
    <button>Search</button>
</form>
<?php if (!$rooms): ?>
    <p class="card muted">No rooms match your search.</p>
<?php endif; ?>
<?php foreach ($rooms as $room): ?>
    <article class="card room-row">
        <div class="room-art <?= room_icon($room['type']) ?>"><?= icon(room_icon($room['type'])) ?></div>
        <div>
            <h2><?= e($room['name']) ?></h2>
            <div class="features">
                <span>Seats <?= (int) $room['capacity'] ?></span>
                <?php foreach (array_filter(array_map('trim', explode(',', (string) $room['description']))) as $feature): ?>
                    <span><?= e($feature) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <a class="btn row-action" href="reserve.php?room_id=<?= (int) $room['id'] ?>" aria-label="Reserve <?= e($room['name']) ?>">Reserve</a>
    </article>
<?php endforeach; ?>
<?php include 'footer.php'; ?>
