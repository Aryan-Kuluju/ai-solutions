<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$eventsObj = new Events();
$eventsList = $eventsObj->getAll();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'delete' && $id) {
        $eventsObj->delete($id);
        header('Location: events-manage.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - Admin Panel</title>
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
                <h1>Manage Events</h1>
                <a href="event-form.php" class="btn btn-primary">+ New Event</a>
            </header>

            <main class="admin-content">
                <div class="admin-card">
                    <?php if (count($eventsList) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th style="width:150px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eventsList as $event): ?>
                            <?php
                            $isUpcoming = $event['event_date'] >= date('Y-m-d');
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($event['title']) ?></strong>
                                    <?php if ($event['description']): ?>
                                    <div style="font-size:0.875rem;color:var(--secondary-500);margin-top:0.25rem">
                                        <?= htmlspecialchars(mb_strimwidth($event['description'], 0, 60, '...')) ?>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:0.5rem">
                                        <div style="text-align:center;background:var(--primary-50);padding:0.25rem 0.5rem;border-radius:0.25rem">
                                            <div style="font-size:1.25rem;font-weight:700;color:var(--primary-600)"><?= date('j', strtotime($event['event_date'])) ?></div>
                                            <div style="font-size:0.7rem;color:var(--primary-600)"><?= date('M Y', strtotime($event['event_date'])) ?></div>
                                        </div>
                                        <span style="font-size:0.75rem;color:<?= $isUpcoming ? 'var(--success)' : 'var(--secondary-400)' ?>">
                                            <?= $isUpcoming ? 'Upcoming' : 'Past' ?>
                                        </span>
                                    </div>
                                </td>
                                <td style="color:var(--secondary-500)"><?= htmlspecialchars($event['location'] ?: 'N/A') ?></td>
                                <td>
                                    <span class="status-badge" style="background:<?= $event['published'] ? 'var(--success)' : 'var(--secondary-300)' ?>;color:white">
                                        <?= $event['published'] ? 'Published' : 'Draft' ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:0.5rem">
                                        <a href="event-form.php?id=<?= $event['id'] ?>" class="action-btn action-btn-edit">Edit</a>
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $event['id'] ?>">
                                            <button type="submit" class="action-btn action-btn-delete" onclick="return confirmDelete()">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="padding:3rem;text-align:center;color:var(--secondary-500)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <p style="margin-top:1rem">No events yet. <a href="event-form.php" style="color:var(--primary-600)">Create your first event</a></p>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
