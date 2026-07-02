<?php require_once 'includes/auth.php'; ?>
<?php
$articlesObj = new Articles();

if (!isset($_GET['id'])) {
    header('Location: articles.php');
    exit;
}

$article = $articlesObj->getById($_GET['id']);

if (!$article || !$article['published']) {
    header('Location: articles.php');
    exit;
}

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Article Header -->
    <section class="page-header">
        <div class="container" style="max-width:900px">
            <a href="articles.php" style="display:inline-flex;align-items:center;gap:0.5rem;color:var(--secondary-600);margin-bottom:1.5rem">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Articles
            </a>

            <div style="display:flex;align-items:center;gap:0.75rem;color:var(--secondary-500);font-size:0.875rem;margin-bottom:1rem">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span><?= formatDate($article['created_at']) ?></span>
                <?php if ($article['author']): ?>
                <span style="width:4px;height:4px;background:var(--secondary-400);border-radius:50%"></span>
                <span>By <?= htmlspecialchars($article['author']) ?></span>
                <?php endif; ?>
            </div>

            <h1 class="page-title" style="text-align:left;font-size:2.5rem"><?= htmlspecialchars($article['title']) ?></h1>

            <?php if ($article['excerpt']): ?>
            <p style="font-size:1.25rem;color:var(--secondary-600);margin-top:1rem"><?= htmlspecialchars($article['excerpt']) ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Featured Image -->
    <?php if ($article['image_url']): ?>
    <section style="padding:0 0 3rem">
        <div class="container" style="max-width:900px">
            <img src="<?= htmlspecialchars($article['image_url']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" style="width:100%;border-radius:1rem;box-shadow:0 10px 30px rgba(0,0,0,0.15)">
        </div>
    </section>
    <?php endif; ?>

    <!-- Article Content -->
    <section class="section">
        <div class="container" style="max-width:900px">
            <div style="font-size:1.125rem;line-height:1.8;color:var(--secondary-700)">
                <?= $article['content'] ?>
            </div>
        </div>
    </section>

    <!-- Back to Articles -->
    <section class="section section-light">
        <div class="container text-center">
            <a href="articles.php" class="btn btn-primary">View All Articles</a>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
