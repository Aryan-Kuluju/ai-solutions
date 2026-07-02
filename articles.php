<?php require_once 'includes/auth.php'; ?>
<?php
$articlesObj = new Articles();
$articles = $articlesObj->getPublished();
$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles & Blog - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Articles & Blog</h1>
            <p class="page-subtitle">Stay updated with the latest insights, trends, and news from the world of technology.</p>
        </div>
    </section>

    <!-- Articles Grid -->
    <section class="section">
        <div class="container">
            <?php if (count($articles) > 0): ?>
            <div class="grid grid-3">
                <?php foreach ($articles as $article): ?>
                <a href="article.php?id=<?= $article['id'] ?>" class="card" style="text-decoration:none">
                    <div style="aspect-ratio:16/9;background:var(--secondary-100);overflow:hidden">
                        <?php if ($article['image_url']): ?>
                        <img src="<?= htmlspecialchars($article['image_url']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" style="width:100%;height:100%;object-fit:cover">
                        <?php else: ?>
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--primary-100),var(--secondary-100))">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--primary-300)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div style="display:flex;align-items:center;gap:0.5rem;color:var(--secondary-500);font-size:0.875rem;margin-bottom:0.75rem">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span><?= formatDate($article['created_at']) ?></span>
                            <?php if ($article['author']): ?>
                            <span>• <?= htmlspecialchars($article['author']) ?></span>
                            <?php endif; ?>
                        </div>
                        <h3 class="card-title"><?= htmlspecialchars($article['title']) ?></h3>
                        <p class="card-text" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?= htmlspecialchars($article['excerpt'] ?? strip_tags($article['content'])) ?></p>
                        <div style="display:flex;align-items:center;gap:0.5rem;color:var(--primary-600);font-weight:500;margin-top:1rem">
                            Read More
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding:4rem">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--secondary-300)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <h2 style="font-size:1.5rem;font-weight:600;color:var(--secondary-700);margin-top:1rem">No Articles Yet</h2>
                <p class="text-secondary mt-1">Check back soon for new content!</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
