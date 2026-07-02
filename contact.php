<?php require_once 'includes/auth.php'; ?>
<?php
$inquiriesObj = new Inquiries();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $messageType = 'error';
    } else {
        $data = [
            'name' => sanitize($_POST['name']),
            'email' => sanitize($_POST['email']),
            'phone' => sanitize($_POST['phone']),
            'company_name' => sanitize($_POST['company_name']),
            'country' => sanitize($_POST['country']),
            'job_title' => sanitize($_POST['job_title']),
            'job_details' => sanitize($_POST['job_details'])
        ];

        if (empty($data['name']) || empty($data['email']) || empty($data['phone']) ||
            empty($data['company_name']) || empty($data['country']) ||
            empty($data['job_title']) || empty($data['job_details'])) {
            $message = 'Please fill in all required fields.';
            $messageType = 'error';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $messageType = 'error';
        } elseif ($inquiriesObj->create($data)) {
            $message = 'Thank you! Your inquiry has been submitted. Our team will get back to you within 24 hours.';
            $messageType = 'success';
        } else {
            $message = 'Error submitting your inquiry. Please try again.';
            $messageType = 'error';
        }
    }
}

$settings = getSettings();
$contactPhone = $settings['contact_phone'] ?? '+1 (555) 123-4567';
$contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
$contactEmail = $settings['contact_email'] ?? 'info@ai-solutions.com';
$contactAddress = $settings['address'] ?? '123 Tech Street, Innovation City, IC 12345';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Contact Us</h1>
            <p class="page-subtitle">Have a question or want to start a project? We'd love to hear from you.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Info -->
                <div>
                    <h2 style="font-size:1.5rem;font-weight:700;margin-bottom:1rem">Get in Touch</h2>
                    <p style="color:var(--secondary-600);margin-bottom:2rem">Fill out the form and our team will get back to you within 24 hours.</p>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <div>
                            <div class="contact-label">Phone</div>
                            <div class="contact-value"><a href="tel:<?= htmlspecialchars($contactPhoneHref, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($contactPhone) ?></a></div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <div class="contact-label">Email</div>
                            <div class="contact-value"><a href="mailto:<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($contactEmail) ?></a></div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 6-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <div class="contact-label">Address</div>
                            <div class="contact-value"><?= htmlspecialchars($contactAddress) ?></div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <div class="contact-label">Business Hours</div>
                            <div class="contact-value">
                                Mon - Fri: 9:00 AM - 6:00 PM<br>
                                Sat - Sun: Closed
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <?php if ($message): ?>
                    <div class="alert alert-<?= $messageType ?> mb-3"><?= $message ?></div>
                    <?php endif; ?>

                    <form method="POST" class="contact-form">
                        <?= csrfField() ?>
                        <h3 style="font-size:1.5rem;font-weight:600;margin-bottom:1.5rem">Tell Us About Your Project</h3>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                            <div class="form-group">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="name" class="form-input" required placeholder="John Doe" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-input" required placeholder="john@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                            <div class="form-group">
                                <label class="form-label">Phone Number *</label>
                                <input type="tel" name="phone" class="form-input" required placeholder="+1 (555) 123-4567" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Company Name *</label>
                                <input type="text" name="company_name" class="form-input" required placeholder="Acme Corp" value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                            <div class="form-group">
                                <label class="form-label">Country *</label>
                                <input type="text" name="country" class="form-input" required placeholder="United States" value="<?= htmlspecialchars($_POST['country'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Job Title *</label>
                                <input type="text" name="job_title" class="form-input" required placeholder="IT Manager" value="<?= htmlspecialchars($_POST['job_title'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Job Details *</label>
                            <textarea name="job_details" rows="5" class="form-input form-textarea" required placeholder="Tell us about your project requirements..."><?= htmlspecialchars($_POST['job_details'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%">Submit Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Placeholder -->
    <section style="height:300px;background:linear-gradient(135deg,var(--primary-50),var(--secondary-50));display:flex;align-items:center;justify-content:center">
        <div class="text-center">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--primary-600)" stroke-width="2"><path d="M21 10c0 6-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <p class="text-secondary mt-2">Map integration available</p>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
