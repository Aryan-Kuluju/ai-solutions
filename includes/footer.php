<?php
$settings = $settings ?? getSettings();
$contactPhone = $settings['contact_phone'] ?? '+1 (555) 123-4567';
$contactEmail = $settings['contact_email'] ?? 'info@ai-solutions.com';
$contactAddress = $settings['address'] ?? '123 Tech Street, Innovation City';
?>
<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo">
                    <div class="logo-icon">AI</div>
                    <span><?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></span>
                </div>
                <p class="footer-text"><?= htmlspecialchars($settings['tagline'] ?? 'Innovative Software Solutions for Your Business') ?></p>
            </div>

            <div>
                <h4 class="footer-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="articles.php">Articles</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Services</h4>
                <ul class="footer-links">
                    <li><a href="services.php">Software Development</a></li>
                    <li><a href="services.php">Web Applications</a></li>
                    <li><a href="services.php">Mobile Apps</a></li>
                    <li><a href="services.php">AI & Machine Learning</a></li>
                    <li><a href="services.php">Cloud Services</a></li>
                </ul>
            </div>

            <div>
                <h4 class="footer-title">Contact Info</h4>
                <div class="footer-contact-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 6-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span><?= htmlspecialchars($contactAddress) ?></span>
                </div>
                <div class="footer-contact-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/></svg>
                    <span><?= htmlspecialchars($contactPhone) ?></span>
                </div>
                <div class="footer-contact-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    <span><?= htmlspecialchars($contactEmail) ?></span>
                </div>
                <div class="footer-contact-item">
                      <a href="admin/login.php" class="footer-links">Admin</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copyright">&copy; <?= date('Y') ?> <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?>. All rights reserved.</p>
        </div>
    </div>
</footer>
