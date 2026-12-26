<?php
require_once 'config.php';
require_login();

$u = user();

$stmt = db()->prepare(
    'SELECT b.*, e.title, e.venue, e.city, e.event_date,
            e.event_time, e.image_url
     FROM bookings b
     JOIN events e ON e.id=b.event_id
     WHERE b.user_id=?
     ORDER BY b.booked_at DESC'
);

$stmt->execute([$u['id']]);
$bookings = $stmt->fetchAll();

$events = [];

if (in_array($u['role'], ['organizer', 'admin'], true)) {
    if ($u['role'] === 'admin') {
        $events = db()->query(
            'SELECT e.*,
             (SELECT COALESCE(SUM(quantity),0)
              FROM bookings b WHERE b.event_id=e.id AND b.status="confirmed") booked
             FROM events e ORDER BY e.created_at DESC'
        )->fetchAll();
    } else {
        $stmt = db()->prepare(
            'SELECT e.*,
             (SELECT COALESCE(SUM(quantity),0)
              FROM bookings b WHERE b.event_id=e.id AND b.status="confirmed") booked
             FROM events e WHERE organizer_id=? ORDER BY e.created_at DESC'
        );
        $stmt->execute([$u['id']]);
        $events = $stmt->fetchAll();
    }
}

$totalSpent = 0;
foreach ($bookings as $b) {
    $totalSpent += (float)$b['total'];
}

$upcomingCount = 0;
foreach ($bookings as $b) {
    if ($b['event_date'] >= date('Y-m-d')) {
        $upcomingCount++;
    }
}

$page_title = 'Dashboard';
require 'header.php';
?>

<section class="section dashboard">
    <div class="dashboard-banner">
        <div>
            <small class="eyebrow">YOUR EVENTFLOW SPACE</small>
            <h1>Hello, <?= e(explode(' ', $u['name'])[0]) ?>! ✨</h1>
            <p>Your next unforgettable experience is just around the corner.</p>
            <div class="dash-actions">
                <a class="btn" href="index.php">Explore events ↗</a>
                <?php if (in_array($u['role'], ['organizer', 'admin'], true)): ?>
                    <a class="btn white" href="create-event.php">＋ Create event</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="banner-decoration">✦</div>
    </div>

    <div class="stats colorful-stats">
        <div class="stat-purple">
            <span>🎟️</span>
            <small>YOUR BOOKINGS</small>
            <b><?= count($bookings) ?></b>
        </div>

        <div class="stat-orange">
            <span>🗓️</span>
            <small>UPCOMING EXPERIENCES</small>
            <b><?= $upcomingCount ?></b>
        </div>

        <div class="stat-green">
            <span>💳</span>
            <small>TOTAL BOOKING VALUE</small>
            <b><?= money($totalSpent) ?></b>
        </div>
    </div>

    <?php if (in_array($u['role'], ['organizer', 'admin'], true)): ?>
        <h2><?= $u['role'] === 'admin' ? 'All platform events' : 'Your organised events' ?></h2>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>EVENT</th>
                    <th>DATE</th>
                    <th>CITY</th>
                    <th>BOOKINGS</th>
                </tr>

                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td><?= e($ev['title']) ?></td>
                        <td><?= date('d M Y', strtotime($ev['event_date'])) ?></td>
                        <td><?= e($ev['city']) ?></td>
                        <td><?= number_format($ev['booked']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>

    <div class="ticket-heading">
        <div>
            <small class="eyebrow">YOUR RESERVATIONS</small>
            <h2>Your tickets 🎫</h2>
            <p class="muted">All your booked experiences in one place.</p>
        </div>
        <a href="index.php" class="text-link">Discover more events →</a>
    </div>

    <?php if (!$bookings): ?>
        <div class="empty">
            <h3>Your next experience awaits!</h3>
            <p>You have not reserved a ticket yet. Find an event you love.</p>
            <a class="btn" href="index.php">Discover events ↗</a>
        </div>
    <?php else: ?>
        <div class="ticket-list">
            <?php foreach ($bookings as $b): ?>
                <div class="ticket colorful-ticket">
                    <?php if (!empty($b['image_url'])): ?>
                        <img src="<?= e($b['image_url']) ?>" alt="<?= e($b['title']) ?>">
                    <?php endif; ?>

                    <div class="date">
                        <b><?= date('d', strtotime($b['event_date'])) ?></b>
                        <?= strtoupper(date('M', strtotime($b['event_date']))) ?>
                    </div>

                    <div class="ticket-info">
                        <b><?= e($b['title']) ?></b>
                        <p><?= e($b['venue']) ?> · <?= e($b['city']) ?></p>
                        <small>REFERENCE: <?= e($b['ticket_code']) ?></small>
                        <small><?= (int)$b['quantity'] ?> ticket(s) · <?= date('g:i A', strtotime($b['event_time'])) ?></small>
                    </div>

                    <strong><?= money($b['total']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require 'footer.php'; ?>