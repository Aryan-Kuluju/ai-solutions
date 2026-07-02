<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$servicesObj = new Services();
$servicesList = $servicesObj->getAll();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'delete' && $id) {
        $servicesObj->delete($id);
        header('Location: services-manage.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Admin Panel</title>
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
                <h1>Manage Services</h1>
                <a href="service-form.php" class="btn btn-primary">+ Add Service</a>
            </header>

            <main class="admin-content">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1rem">
                    <?php foreach ($servicesList as $service): ?>
                    <div class="admin-card" style="padding:1rem">
                        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:0.75rem">
                            <div style="width:48px;height:48px;background:var(--primary-100);border-radius:0.5rem;display:flex;align-items:center;justify-content:center">
                                <span style="font-size:1.25rem">📦</span>
                            </div>
                            <span class="status-badge" style="background:<?= $service['published'] ? 'var(--success)' : 'var(--secondary-300)' ?>;color:white">
                                <?= $service['published'] ? 'Published' : 'Hidden' ?>
                            </span>
                        </div>
                        <h3 style="font-size:1rem;font-weight:600;margin-bottom:0.25rem"><?= htmlspecialchars($service['title']) ?></h3>
                        <p style="font-size:0.85rem;color:var(--secondary-500);margin-bottom:0.75rem">
                            <?= htmlspecialchars(mb_strimwidth($service['description'], 0, 100, '...')) ?>
                        </p>
                        <div style="display:flex;gap:0.5rem">
                            <a href="service-form.php?id=<?= $service['id'] ?>" class="action-btn action-btn-edit" style="flex:1;text-align:center">Edit</a>
                            <form method="POST" style="display:inline">
                                    <?= csrfField() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $service['id'] ?>">
                                <button type="submit" class="action-btn action-btn-delete" onclick="return confirmDelete()">Delete</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <?php if (count($servicesList) === 0): ?>
                    <div class="admin-card" style="padding:2rem;text-align:center">
                        <p style="color:var(--secondary-500)">No services yet. <a href="service-form.php" style="color:var(--primary-600)">Add your first service</a></p>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
