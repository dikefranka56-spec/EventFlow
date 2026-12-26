<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare(
    "SELECT e.*, u.name organizer,
    (SELECT COALESCE(SUM(quantity),0)
     FROM bookings WHERE event_id=e.id AND status='confirmed') sold
     FROM events e
     JOIN users u ON u.id=e.organizer_id
     WHERE e.id=? AND e.status='published'"
);

$stmt->execute([$id]);
$ev = $stmt->fetch();

if (!$ev) {
    header('Location: index.php');
    exit;
}

$left = max(0, $ev['capacity'] - $ev['sold']);
$page_title = $ev['title'];

require 'header.php';
?>

<section class="section detail">
    <a href="index.php" class="back">← Back to events</a>

    <div class="detail-grid">
        <div>
            <?php if (!empty($ev['image_url'])): ?>
                <img class="detail-img"
                     src="<?= e($ev['image_url']) ?>"
                     alt="<?= e($ev['title']) ?>">
            <?php endif; ?>

            <small class="eyebrow"><?= e($ev['category']) ?></small>
            <h1><?= e($ev['title']) ?></h1>
            <p><?= nl2br(e($ev['description'])) ?></p>
            <p class="organizer">Organised by <b><?= e($ev['organizer']) ?></b></p>
        </div>

        <aside class="book-card">
            <small class="eyebrow">EVENT DETAILS</small>

            <h3><?= date('l, d F Y', strtotime($ev['event_date'])) ?></h3>
            <p><?= date('g:i A', strtotime($ev['event_time'])) ?></p>

            <hr>

            <h3><?= e($ev['venue']) ?></h3>
            <p><?= e($ev['city']) ?></p>

            <hr>

            <h2><?= money($ev['price']) ?> <small>/ ticket</small></h2>
            <p><?= number_format($left) ?> tickets remaining</p>

            <?php if (!$left): ?>
                <button class="btn dark" disabled>Sold out</button>
            <?php elseif (!logged_in()): ?>
                <a class="btn" href="login.php">Sign in to book ↗</a>
            <?php else: ?>
                <form method="post" action="book.php">
                    <input type="hidden" name="event_id" value="<?= $id ?>">

                    <label>
                        Tickets
                        <select name="quantity">
                            <?php for ($n = 1; $n <= min(8, $left); $n++): ?>
                                <option value="<?= $n ?>"><?= $n ?></option>
                            <?php endfor; ?>
                        </select>
                    </label>

                    <button class="btn">Reserve my spot ↗</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>
</section>

<?php require 'footer.php'; ?>