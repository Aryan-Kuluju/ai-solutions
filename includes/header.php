<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$settings = $settings ?? getSettings();
$contactPhone = $settings['contact_phone'] ?? '+1 (555) 123-4567';
$contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
$contactEmail = $settings['contact_email'] ?? 'info@ai-solutions.com';
?>
<!-- Top Bar -->
<div class="top-bar" style="<?= strpos($currentPage, 'admin') !== false ? 'display:none' : '' ?>">
    <div class="container">
        <div class="top-bar-content">
            <div class="top-bar-left">
                <a href="tel:<?= htmlspecialchars($contactPhoneHref, ENT_QUOTES, 'UTF-8') ?>" class="top-bar-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span><?= htmlspecialchars($contactPhone) ?></span>
                </a>
                <a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>" class="top-bar-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <span><?= htmlspecialchars($contactEmail) ?></span>
                </a>
            </div>
            <div class="top-bar-right">
                <a href="#"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
                <a href="#"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg></a>
                <a href="#"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></a>
            </div>
        </div>
    </div>
</div>

<!-- Header -->
<header class="main-header">
    <div class="container">
        <div class="header-content">
            <a href="index.php" class="logo">
                <div class="logo-icon">AI</div>
                    <span><?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></span>
            </a>

            <nav class="main-nav">
                <a href="index.php" class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a>
                <a href="about.php" class="nav-link <?= $currentPage == 'about.php' ? 'active' : '' ?>">About</a>
                <a href="services.php" class="nav-link <?= $currentPage == 'services.php' ? 'active' : '' ?>">Services</a>
                <a href="feedback.php" class="nav-link <?= $currentPage == 'feedback.php' ? 'active' : '' ?>">Feedback</a>
                <a href="articles.php" class="nav-link <?= $currentPage == 'articles.php' ? 'active' : '' ?>">Articles</a>
                <a href="events.php" class="nav-link <?= $currentPage == 'events.php' ? 'active' : '' ?>">Events</a>
                <a href="gallery.php" class="nav-link <?= $currentPage == 'gallery.php' ? 'active' : '' ?>">Gallery</a>
                <a href="contact.php" class="nav-link <?= $currentPage == 'contact.php' ? 'active' : '' ?>">Contact</a>
            </nav>

            <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
            </button>
        </div>

        <div id="mobileMenu" class="mobile-menu">
            <a href="index.php" class="mobile-nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="about.php" class="mobile-nav-link <?= $currentPage == 'about.php' ? 'active' : '' ?>">About</a>
            <a href="services.php" class="mobile-nav-link <?= $currentPage == 'services.php' ? 'active' : '' ?>">Services</a>
            <a href="feedback.php" class="mobile-nav-link <?= $currentPage == 'feedback.php' ? 'active' : '' ?>">Feedback</a>
            <a href="articles.php" class="mobile-nav-link <?= $currentPage == 'articles.php' ? 'active' : '' ?>">Articles</a>
            <a href="events.php" class="mobile-nav-link <?= $currentPage == 'events.php' ? 'active' : '' ?>">Events</a>
            <a href="gallery.php" class="mobile-nav-link <?= $currentPage == 'gallery.php' ? 'active' : '' ?>">Gallery</a>
            <a href="contact.php" class="mobile-nav-link <?= $currentPage == 'contact.php' ? 'active' : '' ?>">Contact</a>
        </div>
    </div>
</header>
