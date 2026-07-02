<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$servicesObj = new Services();

$editService = null;
if (isset($_GET['id'])) {
    $editService = $servicesObj->getById($_GET['id']);
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $data = [
        'title' => sanitize($_POST['title']),
        'description' => sanitize($_POST['description']),
        'icon' => sanitize($_POST['icon'] ?? 'code'),
        'features' => sanitize($_POST['features'] ?? ''),
        'published' => isset($_POST['published']) ? 1 : 0
    ];

    if ($editService) {
        if ($servicesObj->update($_GET['id'], $data)) {
            header('Location: services-manage.php');
            exit;
        } else {
            $error = 'Failed to update service';
        }
    } else {
        if ($servicesObj->create($data)) {
            header('Location: services-manage.php');
            exit;
        } else {
            $error = 'Failed to create service';
        }
    }
    }
}

$icons = ['code', 'globe', 'smartphone', 'brain', 'cloud', 'database', 'shield', 'zap'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editService ? 'Edit' : 'Add' ?> Service - Admin Panel</title>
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
                <h1><?= $editService ? 'Edit' : 'Add New' ?> Service</h1>
                <a href="services-manage.php" class="btn btn-secondary">Back to Services</a>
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
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-input" required
                                    value="<?= htmlspecialchars($editService['title'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description *</label>
                                <textarea name="description" rows="3" class="form-input form-textarea" required><?= htmlspecialchars($editService['description'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Icon</label>
                                <select name="icon" class="form-input form-select">
                                    <?php foreach ($icons as $icon): ?>
                                    <option value="<?= $icon ?>" <?= ($editService['icon'] ?? '') === $icon ? 'selected' : '' ?>>
                                        <?= ucfirst($icon) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Features (comma-separated)</label>
                                <textarea name="features" rows="3" class="form-input form-textarea"
                                    style="font-family:monospace;font-size:14px"
                                    placeholder="Feature 1, Feature 2, Feature 3"><?= htmlspecialchars($editService['features'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                                    <input type="checkbox" name="published" <?= ($editService['published'] ?? 1) ? 'checked' : '' ?>
                                        style="width:18px;height:18px">
                                    <span>Publish immediately</span>
                                </label>
                            </div>

                            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                                <button type="submit" class="btn btn-primary">
                                    <?= $editService ? 'Update Service' : 'Add Service' ?>
                                </button>
                                <a href="services-manage.php" class="btn btn-secondary">Cancel</a>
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
