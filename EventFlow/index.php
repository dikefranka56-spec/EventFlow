<?php
require_once 'config.php';

$page_title = 'Discover Events';

$q = trim($_GET['q'] ?? '');
$cat = trim($_GET['category'] ?? '');

$sql = "SELECT e.*, u.name AS organizer,
        (SELECT COALESCE(SUM(quantity),0)
         FROM bookings b
         WHERE b.event_id=e.id AND b.status='confirmed') AS sold
        FROM events e
        JOIN users u ON u.id=e.organizer_id
        WHERE e.status='published'
        AND e.event_date >= CURDATE()";

$args = [];

if ($q !== '') {
    $sql .= " AND (e.title LIKE ? OR e.city LIKE ? OR e.venue LIKE ?)";
    $args[] = "%$q%";
    $args[] = "%$q%";
    $args[] = "%$q%";
}

if ($cat !== '') {
    $sql .= " AND e.category=?";
    $args[] = $cat;
}

$sql .= " ORDER BY e.event_date ASC LIMIT 35";

$stmt = db()->prepare($sql);
$stmt->execute($args);
$events = $stmt->fetchAll();

$categories = db()->query(
    "SELECT DISTINCT category FROM events ORDER BY category"
)->fetchAll(PDO::FETCH_COLUMN);

require 'header.php';
?>

<section class="hero">
    <div>
        <small class="eyebrow">YOUR NEXT GREAT EXPERIENCE STARTS HERE</small>
        <h1>Find your people.<br><em>Feel the moment.</em></h1>
        <p>Discover concerts, technology events, business meetups,
        festivals and unforgettable experiences.</p>
        <a class="btn big" href="#discover">Explore events ↗</a>
    </div>

    <div class="hero-photo"></div>
</section>

<section class="search" id="discover">
    <form method="get">
        <label>
            <span>SEARCH EVENTS</span>
            <input name="q" value="<?= e($q) ?>"
                   placeholder="Event name, venue or city">
        </label>

        <label>
            <span>CATEGORY</span>
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c) ?>"
                        <?= $cat === $c ? 'selected' : '' ?>>
                        <?= e($c) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <button class="btn dark">Find events →</button>
    </form>
</section>

<section class="section">
    <div class="heading">
        <small class="eyebrow">CURATED FOR YOU</small>
        <h2>Upcoming <em>experiences</em></h2>
        <p>Discover something exciting. Book your place.</p>
    </div>

    <?php if (!$events): ?>
        <div class="empty">
            <h3>No upcoming events found</h3>
            <p>Try another search.</p>
            <a href="index.php" class="btn">View all events</a>
        </div>
    <?php else: ?>

        <div class="event-grid">
            <?php foreach ($events as $ev):
                $remaining = max(0, (int)$ev['capacity'] - (int)$ev['sold']);
                $image = $ev['image_url'] ?? '';
            ?>

                <article class="event-card">

                    <a class="event-cover"
                       href="event.php?id=<?= (int)$ev['id'] ?>">

                        <?php if ($image): ?>
                            <img src="<?= e($image) ?>"
                                 alt="<?= e($ev['title']) ?>"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="event-placeholder">
                                EVENTFLOW
                            </div>
                        <?php endif; ?>

                        <span class="event-category">
                            <?= e($ev['category']) ?>
                        </span>
                    </a>

                    <div class="event-card-content">

                        <div class="event-date">
                            <strong><?= date('d', strtotime($ev['event_date'])) ?></strong>
                            <span><?= strtoupper(date('M', strtotime($ev['event_date']))) ?></span>
                        </div>

                        <div class="event-details">
                            <h3>
                                <a href="event.php?id=<?= (int)$ev['id'] ?>">
                                    <?= e($ev['title']) ?>
                                </a>
                            </h3>

                            <p class="event-location">
                                <?= e($ev['venue']) ?>,
                                <?= e($ev['city']) ?>
                            </p>

                            <div class="event-price-row">
                                <div>
                                    <small>TICKET PRICE</small>
                                    <strong class="event-price">
                                        <?= (float)$ev['price'] > 0
                                            ? money($ev['price'])
                                            : 'FREE' ?>
                                    </strong>
                                </div>

                                <a class="reserve-btn"
                                   href="event.php?id=<?= (int)$ev['id'] ?>">
                                    Reserve →
                                </a>
                            </div>

                            <small class="spots">
                                <?= number_format($remaining) ?> tickets remaining
                            </small>
                        </div>
                    </div>

                </article>

            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</section>

<?php require 'footer.php'; ?>