<?php require_once 'includes/auth.php'; ?>
<?php $servicesObj = new Services(); ?>
<?php $services = $servicesObj->getPublished(); ?>
<?php $settings = getSettings(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Our Services</h1>
            <p class="page-subtitle">Comprehensive software solutions designed to meet your unique business needs. From concept to deployment, we've got you covered.</p>
        </div>
    </section>

    <!-- Services List -->
    <section class="section">
        <div class="container">
            <?php foreach ($services as $index => $service): ?>
            <div style="display:grid;grid-template-columns:1fr;gap:3rem;align-items:center;margin-bottom:4rem" class="md-grid-2 <?= $index % 2 === 1 ? 'md-reverse' : '' ?>">
                <div class="<?= $index % 2 === 1 ? 'md-order-2' : '' ?>">
                    <div class="service-icon" style="width:64px;height:64px;margin-bottom:1.5rem">
                        <?php
                        $icons = [
                            'code' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
                            'globe' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                            'smartphone' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
                            'brain' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z"/></svg>',
                            'cloud' => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>',
                        ];
                        echo $icons[$service['icon']] ?? $icons['code'];
                        ?>
                    </div>
                    <h2 style="font-size:1.75rem;font-weight:700;margin-bottom:1rem"><?= htmlspecialchars($service['title']) ?></h2>
                    <p style="color:var(--secondary-600);font-size:1.1rem;margin-bottom:1.5rem"><?= htmlspecialchars($service['description']) ?></p>
                    <?php if ($service['features']): ?>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem">
                        <?php foreach (explode(',', $service['features']) as $feature): ?>
                        <div style="display:flex;align-items:center;gap:0.5rem">
                            <div style="width:24px;height:24px;background:var(--accent-100);border-radius:50%;display:flex;align-items:center;justify-content:center">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--accent-600)" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            <span style="color:var(--secondary-700)"><?= htmlspecialchars(trim($feature)) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="<?= $index % 2 === 1 ? 'md-order-1' : '' ?>">
                    <div style="background:linear-gradient(135deg,var(--primary-50),var(--secondary-50));border-radius:1rem;padding:4rem;display:flex;align-items:center;justify-content:center;min-height:300px">
                        <?php echo $icons[$service['icon']] ?? $icons['code']; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (count($services) === 0): ?>
            <div class="text-center">
                <p class="text-secondary">Services coming soon!</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA -->
    <section class="section section-light">
        <div class="container">
            <div class="cta-section" style="background:linear-gradient(135deg,var(--primary-600),var(--primary-700))">
                <h2 class="cta-title">Ready to Start Your Project?</h2>
                <p class="cta-text" style="color:var(--primary-100)">Let's discuss your requirements and create a solution that drives your business forward.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn btn-white">Get a Free Consultation</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
