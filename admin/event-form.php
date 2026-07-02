<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$eventsObj = new Events();

$editEvent = null;
if (isset($_GET['id'])) {
    $editEvent = $eventsObj->getById($_GET['id']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $data = [
        'title' => sanitize($_POST['title']),
        'description' => sanitize($_POST['description'] ?? ''),
        'event_date' => $_POST['event_date'],
        'location' => sanitize($_POST['location'] ?? ''),
        'image_url' => sanitize($_POST['image_url'] ?? ''),
        'published' => isset($_POST['published']) ? 1 : 0
    ];

    if ($editEvent) {
        if ($eventsObj->update($_GET['id'], $data)) {
            header('Location: events-manage.php');
            exit;
        } else {
            $error = 'Failed to update event';
        }
    } else {
        if ($eventsObj->create($data)) {
            header('Location: events-manage.php');
            exit;
        } else {
            $error = 'Failed to create event';
        }
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editEvent ? 'Edit' : 'New' ?> Event - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="admin-main">
            <header class="admin-header">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
                </button>
                <h1><?= $editEvent ? 'Edit' : 'Create New' ?> Event</h1>
                <a href="events-manage.php" class="btn btn-secondary">Back to Events</a>
            </header>

            <main class="admin-content">
                <?php if ($error): ?>
                <div class="alert alert-error mb-3"><?= $error ?></div>
                <?php endif; ?>

                <div class="admin-card">
                    <div class="admin-card-body">
                        <form method="POST" style="max-width:600px">
                            <?= csrfField() ?>
                            <div class="form-group">
                                <label class="form-label">Event Title *</label>
                                <input type="text" name="title" class="form-input" required
                                    value="<?= htmlspecialchars($editEvent['title'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="3" class="form-input form-textarea"><?= htmlspecialchars($editEvent['description'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Event Date *</label>
                                <input type="date" name="event_date" class="form-input" required
                                    value="<?= htmlspecialchars($editEvent['event_date'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-input"
                                    value="<?= htmlspecialchars($editEvent['location'] ?? '') ?>"
                                    placeholder="e.g., Convention Center, City">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Image URL</label>
                                <input type="url" name="image_url" class="form-input"
                                    value="<?= htmlspecialchars($editEvent['image_url'] ?? '') ?>"
                                    placeholder="https://...">
                            </div>

                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                                    <input type="checkbox" name="published" <?= ($editEvent['published'] ?? false) ? 'checked' : '' ?>
                                        style="width:18px;height:18px">
                                    <span>Publish immediately</span>
                                </label>
                            </div>

                            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                                <button type="submit" class="btn btn-primary">
                                    <?= $editEvent ? 'Update Event' : 'Create Event' ?>
                                </button>
                                <a href="events-manage.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
