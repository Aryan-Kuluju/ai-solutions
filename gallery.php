<?php require_once 'includes/auth.php'; ?>
<?php
$galleryObj = new Gallery();
$images = $galleryObj->getPublished();
$categories = ['all', ...array_unique(array_column($images, 'category'))];

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Photo Gallery</h1>
            <p class="page-subtitle">Explore our work, team events, and company culture through our photo gallery.</p>
        </div>
    </section>

    <!-- Gallery -->
    <section class="section">
        <div class="container">
            <?php if (count($images) > 0): ?>
            <!-- Category Filter -->
            <div class="gallery-filter">
                <?php foreach ($categories as $cat): ?>
                <button class="filter-btn <?= $cat === 'all' ? 'active' : '' ?>" onclick="filterGallery('<?= $cat ?>', this)"><?= ucfirst($cat) ?></button>
                <?php endforeach; ?>
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-grid">
                <?php foreach ($images as $img): ?>
                <div class="gallery-item" data-category="<?= $img['category'] ?>">
                    <img src="<?= htmlspecialchars($img['image_url']) ?>" alt="<?= htmlspecialchars($img['title']) ?>" onerror="this.src='https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=400'">
                    <div class="gallery-overlay">
                        <h4><?= htmlspecialchars($img['title']) ?></h4>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding:4rem">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--secondary-300)" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <h2 style="font-size:1.5rem;font-weight:600;color:var(--secondary-700);margin-top:1rem">No Photos Yet</h2>
                <p class="text-secondary mt-1">Check back soon for gallery updates!</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <div class="lightbox-close" onclick="closeLightbox()">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </div>
        <div class="lightbox-nav lightbox-prev" onclick="prevImage()">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        </div>
        <div class="lightbox-content">
            <img id="lightboxImg" src="" alt="">
        </div>
        <div class="lightbox-nav lightbox-next" onclick="nextImage()">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
