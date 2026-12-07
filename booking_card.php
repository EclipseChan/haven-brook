<article class="card booking-row">
    <div class="room-art <?= room_icon($booking['type']) ?>"><?= icon(room_icon($booking['type'])) ?></div>
    <div>
        <h3><?= e($booking['room_name']) ?></h3>
        <p class="muted"><?= e(date('M j, Y', strtotime($booking['date']))) ?> · <?= e(booking_time($booking)) ?></p>
        <?php if (!empty($showPurpose) && $booking['purpose']): ?>
            <p><?= e($booking['purpose']) ?></p>
        <?php endif; ?>
    </div>
    <div class="booking-actions">
        <?php
        $status = $booking['status'];
        $label = ($tab ?? null) === 'past' && $status === 'approved' ? 'Past' : ($status === 'approved' ? 'Confirmed' : ucfirst($status));
        ?>
        <span class="status <?= e($status) ?>"><?= e($label) ?></span>
        <?php if (!empty($allowCancellation) && in_array($status, ['pending', 'approved'], true)): ?>
            <form method="post" onsubmit="return confirm('Cancel this reservation?');">
                <input type="hidden" name="cancel_id" value="<?= (int) $booking['id'] ?>">
                <button class="secondary">Cancel</button>
            </form>
        <?php endif; ?>
    </div>
</article>
