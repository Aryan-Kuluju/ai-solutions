<?php require_once 'includes/auth.php'; ?>
<?php
$feedbackObj = new Feedback();
$feedbackList = $feedbackObj->getApproved();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $messageType = 'error';
    } else {
        $rating = intval($_POST['rating']);

        if ($rating < 1 || $rating > 5) {
            $message = 'Please choose a rating between 1 and 5.';
            $messageType = 'error';
        } else {
            $data = [
                'customer_name' => sanitize($_POST['name']),
                'rating' => $rating,
                'comment' => sanitize($_POST['comment']),
                'service_type' => sanitize($_POST['service_type'] ?? '')
            ];

            if ($feedbackObj->create($data)) {
                $message = 'Thank you! Your feedback has been submitted and is pending approval.';
                $messageType = 'success';
            } else {
                $message = 'Error submitting feedback. Please try again.';
                $messageType = 'error';
            }
        }
    }
}

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Customer Feedback</h1>
            <p class="page-subtitle">See what our clients have to say about their experience with AI-Solutions. Your feedback helps us improve!</p>
        </div>
    </section>

    <!-- Feedback List -->
    <section class="section">
        <div class="container">
            <h2 style="text-align:center;margin-bottom:2rem">Recent Reviews</h2>
            <?php if (count($feedbackList) > 0): ?>
            <div class="grid grid-3">
                <?php foreach ($feedbackList as $item): ?>
                <div class="feedback-card">
                    <div class="rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $i <= $item['rating'] ? '#fbbf24' : 'none' ?>" stroke="<?= $i <= $item['rating'] ? '#fbbf24' : '#cbd5e1' ?>" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <?php endfor; ?>
                    </div>
                    <p class="feedback-text">"<?= htmlspecialchars($item['comment']) ?>"</p>
                    <div class="feedback-author"><?= htmlspecialchars($item['customer_name']) ?></div>
                    <?php if ($item['service_type']): ?>
                    <div class="feedback-service" style="font-size:0.8rem;background:var(--secondary-100);padding:0.25rem 0.75rem;border-radius:2rem;display:inline-block;margin-top:0.5rem"><?= htmlspecialchars($item['service_type']) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center" style="padding:3rem">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--secondary-300)" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <p class="text-secondary mt-2">No reviews yet. Be the first to share your feedback!</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Submit Feedback -->
    <section class="section section-light">
        <div class="container">
            <div style="max-width:600px;margin:0 auto">
                <h2 style="text-align:center;margin-bottom:2rem">Share Your Experience</h2>

                <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST" class="card" style="padding:2rem">
                    <?= csrfField() ?>
                    <div class="form-group">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Rating *</label>
                        <div style="display:flex;gap:0.5rem">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <label style="cursor:pointer">
                                <input type="radio" name="rating" value="<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?> style="display:none" onchange="updateStars(<?= $i ?>)">
                                <svg id="star-<?= $i ?>" width="32" height="32" viewBox="0 0 24 24" fill="<?= $i <= 5 ? '#fbbf24' : 'none' ?>" stroke="#fbbf24" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Service Type</label>
                        <select name="service_type" class="form-input form-select">
                            <option value="">Select a service (optional)</option>
                            <option value="Custom Software">Custom Software Development</option>
                            <option value="Web Development">Web Application Development</option>
                            <option value="Mobile Development">Mobile App Development</option>
                            <option value="AI Solutions">AI & Machine Learning</option>
                            <option value="Cloud Services">Cloud Services</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Your Review *</label>
                        <textarea name="comment" rows="4" class="form-input form-textarea" required placeholder="Share your experience..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%">Submit Feedback</button>
                </form>
            </div>
        </div>
    </section>

    <script>
    function updateStars(rating) {
        for (let i = 1; i <= 5; i++) {
            const star = document.getElementById('star-' + i);
            star.setAttribute('fill', i <= rating ? '#fbbf24' : 'none');
        }
    }
    </script>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
