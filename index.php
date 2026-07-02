<?php require_once 'includes/auth.php'; ?>
<?php $servicesObj = new Services(); $feedbackObj = new Feedback(); ?>
<?php $services = $servicesObj->getPublished(); ?>
<?php $feedback = $feedbackObj->getApproved(); ?>
<?php $settings = getSettings(); ?>
<?php
$contactPhone = $settings['contact_phone'] ?? '+1 (555) 123-4567';
$contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
$contactEmail = $settings['contact_email'] ?? 'info@ai-solutions.com';
$contactAddress = $settings['address'] ?? '123 Tech Street, Innovation City';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?> - <?= htmlspecialchars($settings['tagline'] ?? 'Innovative Software Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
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
                    <a href="index.php" class="nav-link active">Home</a>
                    <a href="about.php" class="nav-link">About</a>
                    <a href="services.php" class="nav-link">Services</a>
                    <a href="feedback.php" class="nav-link">Feedback</a>
                    <a href="articles.php" class="nav-link">Articles</a>
                    <a href="events.php" class="nav-link">Events</a>
                    <a href="gallery.php" class="nav-link">Gallery</a>
                    <a href="contact.php" class="nav-link">Contact</a>
                </nav>

                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
                </button>
            </div>

            <div id="mobileMenu" class="mobile-menu">
                <a href="index.php" class="mobile-nav-link active">Home</a>
                <a href="about.php" class="mobile-nav-link">About</a>
                <a href="services.php" class="mobile-nav-link">Services</a>
                <a href="feedback.php" class="mobile-nav-link">Feedback</a>
                <a href="articles.php" class="mobile-nav-link">Articles</a>
                <a href="events.php" class="mobile-nav-link">Events</a>
                <a href="gallery.php" class="mobile-nav-link">Gallery</a>
                <a href="contact.php" class="mobile-nav-link">Contact</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <span class="hero-badge-dot"></span>
                        <?= htmlspecialchars($settings['tagline'] ?? 'Innovative Software Solutions for Your Business') ?>
                    </div>
                    <h1 class="hero-title">
                        Transforming Ideas into <span>Digital Reality</span>
                    </h1>
                    <p class="hero-description">
                        <?= htmlspecialchars($settings['tagline'] ?? 'We build cutting-edge software solutions that help businesses thrive in the digital age. From web and mobile apps to AI-powered systems.') ?>
                    </p>
                    <div class="hero-buttons">
                        <a href="contact.php" class="btn btn-primary btn-lg">
                            Get Started
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:8px"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="services.php" class="btn btn-secondary btn-lg">Explore Services</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://images.pexels.com/photos/3182834/pexels-photo-3182834.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Team collaboration">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Services</h2>
                <p class="section-subtitle">Comprehensive solutions tailored to your business needs</p>
            </div>

            <div class="grid grid-3">
                <?php foreach (array_slice($services, 0, 5) as $service): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <?php
                        $icons = [
                            'code' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
                            'globe' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                            'smartphone' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
                            'brain' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z"/></svg>',
                            'cloud' => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>',
                        ];
                        echo $icons[$service['icon']] ?? $icons['code'];
                        ?>
                    </div>
                    <h3 class="card-title"><?= htmlspecialchars($service['title']) ?></h3>
                    <p class="card-text mb-3"><?= htmlspecialchars($service['description']) ?></p>
                    <?php if ($service['features']): ?>
                    <div class="service-features">
                        <?php foreach (explode(',', $service['features']) as $feature): ?>
                        <div class="service-feature">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            <?= htmlspecialchars(trim($feature)) ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-4">
                <a href="services.php" class="btn btn-primary">View All Services</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>100+</h3>
                    <p>Projects Completed</p>
                </div>
                <div class="stat-item">
                    <h3>50+</h3>
                    <p>Happy Clients</p>
                </div>
                <div class="stat-item">
                    <h3>5+</h3>
                    <p>Years Experience</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Support Available</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Feedback Section -->
    <section class="section section-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What Our Clients Say</h2>
                <p class="section-subtitle">Trusted by businesses worldwide</p>
            </div>

            <?php if (count($feedback) > 0): ?>
            <div class="grid grid-3">
                <?php foreach (array_slice($feedback, 0, 6) as $item): ?>
                <div class="feedback-card">
                    <div class="rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $i <= $item['rating'] ? '#fbbf24' : 'none' ?>" stroke="<?= $i <= $item['rating'] ? '#fbbf24' : '#cbd5e1' ?>" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <?php endfor; ?>
                    </div>
                    <p class="feedback-text">"<?= htmlspecialchars($item['comment']) ?>"</p>
                    <div class="feedback-author"><?= htmlspecialchars($item['customer_name']) ?></div>
                    <?php if ($item['service_type']): ?>
                    <div class="feedback-service"><?= htmlspecialchars($item['service_type']) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-center text-secondary">Customer reviews coming soon!</p>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="feedback.php" class="btn btn-secondary">Share Your Feedback</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container">
            <div class="cta-section">
                <h2 class="cta-title">Ready to Start Your Project?</h2>
                <p class="cta-text">Let's discuss how we can help transform your ideas into reality. Our team is ready to assist you.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn btn-white">Contact Us</a>
                    <a href="about.php" class="btn btn-outline">Learn More</a>
                </div>
            </div>
        </div>
    </section>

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

    <!-- Chatbot -->
    <button class="chatbot-toggle" onclick="toggleChatbot()">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    </button>

    <div id="chatbotWindow" class="chatbot-window">
        <div class="chatbot-header">
            <div class="chatbot-avatar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M12 8V4H8"/></svg>
            </div>
            <div>
                <h4 style="font-weight:600">AI Assistant</h4>
                <p style="font-size:0.8rem;opacity:0.9">Always here to help</p>
            </div>
        </div>
        <div id="chatbotMessages" class="chatbot-messages">
            <div class="chat-message bot">
                <div class="message-avatar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="16" height="12" x="4" y="8" rx="2"/></svg>
                </div>
                <div class="message-text">Hello! I'm the AI-Solutions virtual assistant. How can I help you today?</div>
            </div>
        </div>
        <div class="quick-replies">
            <button class="quick-reply" onclick="sendQuickReply('What services do you offer?')">Services?</button>
            <button class="quick-reply" onclick="sendQuickReply('How can I contact you?')">Contact?</button>
            <button class="quick-reply" onclick="sendQuickReply('What is your pricing?')">Pricing?</button>
        </div>
        <div class="chatbot-input">
            <input type="text" id="chatInput" placeholder="Type your message..." onkeypress="handleChatKeypress(event)">
            <button onclick="sendChatMessage()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
