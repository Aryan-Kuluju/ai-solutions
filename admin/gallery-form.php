<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$galleryObj = new Gallery();

$editImage = null;
if (isset($_GET['id'])) {
    $images = $galleryObj->getAll();
    $filtered = array_filter($images, fn($i) => $i['id'] == $_GET['id']);
    $editImage = reset($filtered);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $data = [
        'title' => sanitize($_POST['title']),
        'description' => sanitize($_POST['description'] ?? ''),
        'image_url' => sanitize($_POST['image_url']),
        'category' => sanitize($_POST['category'] ?? 'general'),
        'published' => isset($_POST['published']) ? 1 : 0
    ];

    if ($editImage) {
        if ($galleryObj->update($_GET['id'], $data)) {
            header('Location: gallery-manage.php');
            exit;
        } else {
            $error = 'Failed to update image';
        }
    } else {
        if ($galleryObj->create($data)) {
            header('Location: gallery-manage.php');
            exit;
        } else {
            $error = 'Failed to add image';
        }
    }
    }
}

$categories = ['general', 'team', 'office', 'events', 'projects'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editImage ? 'Edit' : 'Add' ?> Image - Admin Panel</title>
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
                <h1><?= $editImage ? 'Edit' : 'Add' ?> Image</h1>
                <a href="gallery-manage.php" class="btn btn-secondary">Back to Gallery</a>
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
                                    value="<?= htmlspecialchars($editImage['title'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Image URL *</label>
                                <input type="url" name="image_url" class="form-input" required
                                    value="<?= htmlspecialchars($editImage['image_url'] ?? '') ?>"
                                    placeholder="https://...">
                                <?php if (!empty($editImage['image_url'])): ?>
                                <div style="margin-top:1rem;aspect-ratio:16/9;max-width:300px;border-radius:0.5rem;overflow:hidden;background:var(--secondary-100)">
                                    <img src="<?= htmlspecialchars($editImage['image_url']) ?>" style="width:100%;height:100%;object-fit:cover">
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="2" class="form-input form-textarea"><?= htmlspecialchars($editImage['description'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-input form-select">
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>" <?= ($editImage['category'] ?? '') === $cat ? 'selected' : '' ?>>
                                        <?= ucfirst($cat) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                                    <input type="checkbox" name="published" <?= ($editImage['published'] ?? 1) ? 'checked' : '' ?>
                                        style="width:18px;height:18px">
                                    <span>Publish immediately</span>
                                </label>
                            </div>

                            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                                <button type="submit" class="btn btn-primary">
                                    <?= $editImage ? 'Update Image' : 'Add Image' ?>
                                </button>
                                <a href="gallery-manage.php" class="btn btn-secondary">Cancel</a>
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
