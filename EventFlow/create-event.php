<?php
require_once 'config.php';
require_login();

if (!in_array(user()['role'], ['organizer', 'admin'], true)) {
    http_response_code(403);
    exit('Organiser access required.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_time = $_POST['event_time'] ?? '';
    $price = (float)($_POST['price'] ?? 0);
    $capacity = (int)($_POST['capacity'] ?? 0);

    if (
        $title === '' || $category === '' || $description === '' ||
        $venue === '' || $city === '' || $event_date === '' ||
        $event_time === '' || $price < 0 || $capacity < 1
    ) {
        $error = 'Please complete all event details correctly.';
    } elseif (
        empty($_FILES['cover_image']) ||
        $_FILES['cover_image']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = 'Please select a cover image for your event.';
    } elseif ($_FILES['cover_image']['size'] > 5 * 1024 * 1024) {
        $error = 'The cover image must not exceed 5MB.';
    } else {
        $tmp = $_FILES['cover_image']['tmp_name'];
        $mime = mime_content_type($tmp);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime])) {
            $error = 'Only JPG, PNG and WEBP images are allowed.';
        } else {
            $folder = __DIR__ . '/uploads/events/';

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            $imagePath = 'uploads/events/' . $filename;

            if (!move_uploaded_file($tmp, $folder . $filename)) {
                $error = 'The image could not be uploaded. Please try again.';
            } else {
                try {
                    $stmt = db()->prepare(
                        "INSERT INTO events
                        (organizer_id,title,category,description,venue,city,event_date,event_time,price,capacity,image_url)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?)"
                    );

                    $stmt->execute([
                        user()['id'],
                        $title,
                        $category,
                        $description,
                        $venue,
                        $city,
                        $event_date,
                        $event_time,
                        $price,
                        $capacity,
                        $imagePath
                    ]);

                    flash('Your event has been published successfully.');
                    header('Location: dashboard.php');
                    exit;
                } catch (Throwable $e) {
                    if (is_file($folder . $filename)) {
                        unlink($folder . $filename);
                    }
                    $error = 'The event could not be saved. Check your database setup.';
                }
            }
        }
    }
}

$page_title = 'Create an event';
require 'header.php';
?>

<section class="section form-page">
    <a class="back" href="dashboard.php">← Back to dashboard</a>
    <small class="eyebrow">BRING PEOPLE TOGETHER</small>
    <h1>Create an <em>event</em></h1>
    <p class="muted">Share your experience with the EventFlow community.</p>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form class="create-form" method="post" enctype="multipart/form-data">

        <label>
            Event title
            <input type="text" name="title" placeholder="e.g. Lagos Music Festival" required>
        </label>

        <label>
            Category
            <select name="category" required>
                <option value="">Choose category</option>
                <?php foreach ([
                    'Music','Technology','Business','Networking',
                    'Arts & Culture','Food & Drink','Sports',
                    'Education','Fashion','Entertainment','Other'
                ] as $category): ?>
                    <option value="<?= e($category) ?>"><?= e($category) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="wide">
            Event description
            <textarea name="description" rows="5"
                placeholder="Tell people what they can expect..." required></textarea>
        </label>

        <label>
            Venue
            <input type="text" name="venue" placeholder="Event venue" required>
        </label>

        <label>
            City
            <input type="text" name="city" placeholder="e.g. Lagos" required>
        </label>

        <label>
            Event date
            <input type="date" name="event_date" min="<?= date('Y-m-d') ?>" required>
        </label>

        <label>
            Start time
            <input type="time" name="event_time" required>
        </label>

        <label>
            Ticket price (₦)
            <input type="number" name="price" min="0" step="0.01" value="0" required>
        </label>

        <label>
            Ticket capacity
            <input type="number" name="capacity" min="1" value="100" required>
        </label>

        <div class="wide upload-area">
            <label for="cover_image">Event cover image <span class="required">*</span></label>
            <input
                type="file"
                id="cover_image"
                name="cover_image"
                accept="image/jpeg,image/png,image/webp"
                required
            >
            <small>Upload an image from your device. JPG, PNG or WEBP. Maximum 5MB.</small>
            <img id="imagePreview" alt="Cover image preview" style="display:none">
        </div>

        <button class="btn" type="submit">Publish event ↗</button>
    </form>
</section>

<script>
document.getElementById('cover_image').addEventListener('change', function () {
    const preview = document.getElementById('imagePreview');
    const file = this.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
});
</script>

<?php require 'footer.php'; ?>