<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$feedbackObj = new Feedback();
$feedbackList = $feedbackObj->getAll();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'approve' && $id) {
        $feedbackObj->approve($id);
    } elseif ($action === 'unapprove' && $id) {
        $feedbackObj->unapprove($id);
    } elseif ($action === 'delete' && $id) {
        $feedbackObj->delete($id);
    }

    header('Location: feedback-manage.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Admin Panel</title>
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
                <h1>Manage Feedback</h1>
            </header>

            <main class="admin-content">
                <div class="admin-card">
                    <?php if (count($feedbackList) > 0): ?>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1rem;padding:1.5rem">
                        <?php foreach ($feedbackList as $item): ?>
                        <div style="background:var(--secondary-50);border-radius:0.75rem;padding:1.25rem">
                            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:0.75rem">
                                <div class="rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="<?= $i <= $item['rating'] ? '#fbbf24' : 'none' ?>" stroke="#fbbf24" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <?php endfor; ?>
                                </div>
                                <span class="status-badge" style="background:<?= $item['approved'] ? 'var(--success)' : 'var(--warning)' ?>;color:white">
                                    <?= $item['approved'] ? 'Approved' : 'Pending' ?>
                                </span>
                            </div>
                            <p style="color:var(--secondary-700);margin-bottom:0.75rem;font-style:italic">"<?= htmlspecialchars(mb_strimwidth($item['comment'], 0, 150, '...')) ?>"</p>
                            <div style="display:flex;justify-content:space-between;align-items:center">
                                <div>
                                    <div style="font-weight:600"><?= htmlspecialchars($item['customer_name']) ?></div>
                                    <?php if ($item['service_type']): ?>
                                    <div style="font-size:0.75rem;color:var(--secondary-500)"><?= htmlspecialchars($item['service_type']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div style="display:flex;gap:0.5rem">
                                    <form method="POST" style="display:inline">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="<?= $item['approved'] ? 'unapprove' : 'approve' ?>">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="action-btn action-btn-view">
                                            <?= $item['approved'] ? 'Unapprove' : 'Approve' ?>
                                        </button>
                                    </form>
                                    <form method="POST" style="display:inline">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="action-btn action-btn-delete" onclick="return confirmDelete()">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div style="padding:3rem;text-align:center;color:var(--secondary-500)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <p style="margin-top:1rem">No feedback yet</p>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
