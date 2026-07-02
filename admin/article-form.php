<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$articlesObj = new Articles();

$editArticle = null;
if (isset($_GET['id'])) {
    $editArticle = $articlesObj->getById($_GET['id']);
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $data = [
        'title' => sanitize($_POST['title']),
        'content' => sanitizeHtmlContent($_POST['content']),
        'excerpt' => sanitize($_POST['excerpt'] ?? ''),
        'author' => sanitize($_POST['author'] ?? ''),
        'image_url' => sanitize($_POST['image_url'] ?? ''),
        'published' => isset($_POST['published']) ? 1 : 0
    ];

    if ($editArticle) {
        if ($articlesObj->update($_GET['id'], $data)) {
            header('Location: articles-manage.php');
            exit;
        } else {
            $error = 'Failed to update article';
        }
    } else {
        if ($articlesObj->create($data)) {
            header('Location: articles-manage.php');
            exit;
        } else {
            $error = 'Failed to create article';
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
    <title><?= $editArticle ? 'Edit' : 'New' ?> Article - Admin Panel</title>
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
                <h1><?= $editArticle ? 'Edit' : 'Create New' ?> Article</h1>
                <a href="articles-manage.php" class="btn btn-secondary">Back to Articles</a>
            </header>

            <main class="admin-content">
                <?php if ($error): ?>
                <div class="alert alert-error mb-3"><?= $error ?></div>
                <?php endif; ?>

                <div class="admin-card">
                    <div class="admin-card-body">
                        <form method="POST" style="max-width:800px">
                            <?= csrfField() ?>
                            <div class="form-group">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-input" required
                                    value="<?= htmlspecialchars($editArticle['title'] ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Excerpt</label>
                                <textarea name="excerpt" rows="3" class="form-input form-textarea"
                                    placeholder="Short summary shown in article cards"><?= htmlspecialchars($editArticle['excerpt'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Content * (HTML supported)</label>
                                <textarea name="content" rows="12" class="form-input form-textarea" required
                                    style="font-family:monospace;font-size:14px"><?= htmlspecialchars($editArticle['content'] ?? '') ?></textarea>
                            </div>

                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                                <div class="form-group">
                                    <label class="form-label">Author</label>
                                    <input type="text" name="author" class="form-input"
                                        value="<?= htmlspecialchars($editArticle['author'] ?? '') ?>">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Image URL</label>
                                    <input type="url" name="image_url" class="form-input"
                                        value="<?= htmlspecialchars($editArticle['image_url'] ?? '') ?>"
                                        placeholder="https://...">
                                </div>
                            </div>

                            <div class="form-group">
                                <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
                                    <input type="checkbox" name="published" <?= ($editArticle['published'] ?? false) ? 'checked' : '' ?>
                                        style="width:18px;height:18px">
                                    <span>Publish immediately</span>
                                </label>
                            </div>

                            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                                <button type="submit" class="btn btn-primary">
                                    <?= $editArticle ? 'Update Article' : 'Create Article' ?>
                                </button>
                                <a href="articles-manage.php" class="btn btn-secondary">Cancel</a>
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
