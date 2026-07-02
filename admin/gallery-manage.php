<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$galleryObj = new Gallery();
$images = $galleryObj->getAll();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'delete' && $id) {
        $galleryObj->delete($id);
        header('Location: gallery-manage.php');
        exit;
    }

    if ($action === 'toggle' && $id) {
        $image = $galleryObj->getById($id);
        if ($image) {
            $galleryObj->update($id, [
                'title' => $image['title'],
                'description' => $image['description'],
                'image_url' => $image['image_url'],
                'category' => $image['category'],
                'published' => $image['published'] ? 0 : 1
            ]);
        }
        header('Location: gallery-manage.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Admin Panel</title>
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
                <h1>Manage Gallery</h1>
                <a href="gallery-form.php" class="btn btn-primary">+ Add Image</a>
            </header>

            <main class="admin-content">
                <?php if (count($images) > 0): ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:1rem">
                    <?php foreach ($images as $img): ?>
                    <div class="admin-card" style="position:relative">
                        <div style="aspect-ratio:1;overflow:hidden;background:var(--secondary-100)">
                            <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="<?= htmlspecialchars($img['title']) ?>"
                                style="width:100%;height:100%;object-fit:cover"
                                onerror="this.src='https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=400'">
                        </div>
                        <div style="padding:1rem">
                            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:0.5rem">
                                <strong style="font-size:0.95rem"><?= htmlspecialchars($img['title']) ?></strong>
                                <span class="status-badge" style="background:<?= $img['published'] ? 'var(--success)' : 'var(--secondary-300)' ?>;color:white;font-size:0.7rem">
                                    <?= $img['published'] ? 'Published' : 'Hidden' ?>
                                </span>
                            </div>
                            <div style="font-size:0.8rem;color:var(--secondary-500);margin-bottom:0.75rem">
                                <?= ucfirst($img['category']) ?>
                            </div>
                            <div style="display:flex;gap:0.5rem">
                                <form method="POST" style="display:inline;flex:1">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                    <button type="submit" class="action-btn action-btn-view" style="width:100%">
                                        <?= $img['published'] ? 'Hide' : 'Show' ?>
                                    </button>
                                </form>
                                <a href="gallery-form.php?id=<?= $img['id'] ?>" class="action-btn action-btn-edit">Edit</a>
                                <form method="POST" style="display:inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                    <button type="submit" class="action-btn action-btn-delete" onclick="return confirmDelete()">X</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="admin-card">
                    <div style="padding:3rem;text-align:center;color:var(--secondary-500)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <p style="margin-top:1rem">No images yet. <a href="gallery-form.php" style="color:var(--primary-600)">Add your first image</a></p>
                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
