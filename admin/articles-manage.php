<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$articlesObj = new Articles();
$articlesList = $articlesObj->getAll();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'delete' && $id) {
        $articlesObj->delete($id);
        header('Location: articles-manage.php');
        exit;
    }

    if ($action === 'toggle_publish' && $id) {
        $articlesObj->togglePublish($id);
        header('Location: articles-manage.php');
        exit;
    }
}

// Handle form submission
$editArticle = null;
if (isset($_GET['edit'])) {
    $editArticle = $articlesObj->getById($_GET['edit']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - Admin Panel</title>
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
                <h1>Manage Articles</h1>
                <a href="article-form.php" class="btn btn-primary">+ New Article</a>
            </header>

            <main class="admin-content">
                <div class="admin-card">
                    <?php if (count($articlesList) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th style="width:150px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articlesList as $article): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($article['title']) ?></strong></td>
                                <td style="color:var(--secondary-500)"><?= htmlspecialchars($article['author'] ?: 'N/A') ?></td>
                                <td>
                                    <span class="status-badge" style="background:<?= $article['published'] ? 'var(--success)' : 'var(--secondary-300)' ?>;color:white">
                                        <?= $article['published'] ? 'Published' : 'Draft' ?>
                                    </span>
                                </td>
                                <td style="font-size:0.875rem;color:var(--secondary-500)"><?= formatDateShort($article['created_at']) ?></td>
                                <td>
                                    <div style="display:flex;gap:0.5rem">
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="toggle_publish">
                                            <input type="hidden" name="id" value="<?= $article['id'] ?>">
                                            <button type="submit" class="action-btn action-btn-view">
                                                <?= $article['published'] ? 'Unpublish' : 'Publish' ?>
                                            </button>
                                        </form>
                                        <a href="article-form.php?id=<?= $article['id'] ?>" class="action-btn action-btn-edit">Edit</a>
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $article['id'] ?>">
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
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <p style="margin-top:1rem">No articles yet. <a href="article-form.php" style="color:var(--primary-600)">Create your first article</a></p>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
