<?php require_once 'includes/auth.php'; ?>
<?php
$eventsObj = new Events();
$events = $eventsObj->getPublished();

$now = date('Y-m-d');
$upcoming = array_filter($events, fn($e) => $e['event_date'] >= $now);
$past = array_filter($events, fn($e) => $e['event_date'] < $now);

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Timeline - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Events Timeline</h1>
            <p class="page-subtitle">Stay connected with our upcoming events, workshops, and conferences.</p>
        </div>
    </section>

    <!-- Events Timeline -->
    <section class="section">
        <div class="container" style="max-width:900px">
            <?php if (count($events) > 0): ?>
                <?php if (count($upcoming) > 0): ?>
                <h2 style="display:flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;font-size:1.5rem">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--primary-600)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Upcoming Events
                </h2>
                <?php foreach ($upcoming as $event): ?>
                <?php
                $date = new DateTime($event['event_date']);
                $month = $date->format('M');
                $day = $date->format('j');
                $year = $date->format('Y');
                ?>
                <div class="event-card" style="border-color:var(--primary-200);background:linear-gradient(135deg,var(--primary-50),white)">
                    <div class="event-date-box">
                        <div class="event-month"><?= $month ?></div>
                        <div class="event-day"><?= $day ?></div>
                        <div class="event-year"><?= $year ?></div>
                    </div>
                    <div class="event-content">
                        <h3><?= htmlspecialchars($event['title']) ?></h3>
                        <?php if ($event['description']): ?>
                        <p style="color:var(--secondary-600)"><?= htmlspecialchars($event['description']) ?></p>
                        <?php endif; ?>
                        <div class="event-meta">
                            <?php if ($event['location']): ?>
                            <span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 6-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?= htmlspecialchars($event['location']) ?>
                            </span>
                            <?php endif; ?>
                            <span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <?= formatDate($event['event_date']) ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>

                <?php if (count($past) > 0): ?>
                <h2 style="display:flex;align-items:center;gap:0.5rem;margin:3rem 0 1.5rem;font-size:1.5rem">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--secondary-400)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Past Events
                </h2>
                <?php foreach ($past as $event): ?>
                <?php
                $date = new DateTime($event['event_date']);
                $month = $date->format('M');
                $day = $date->format('j');
                $year = $date->format('Y');
                ?>
                <div class="event-card" style="opacity:0.75">
                    <div class="event-date-box">
                        <div class="event-month" style="background:var(--secondary-400)"><?= $month ?></div>
                        <div class="event-day" style="border-color:var(--secondary-300)"><?= $day ?></div>
                        <div class="event-year"><?= $year ?></div>
                    </div>
                    <div class="event-content">
                        <h3><?= htmlspecialchars($event['title']) ?></h3>
                        <?php if ($event['description']): ?>
                        <p style="color:var(--secondary-600)"><?= htmlspecialchars($event['description']) ?></p>
                        <?php endif; ?>
                        <div class="event-meta">
                            <?php if ($event['location']): ?>
                            <span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 6-9 13-9 13s-9-7-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?= htmlspecialchars($event['location']) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            <?php else: ?>
            <div class="text-center" style="padding:4rem">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--secondary-300)" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <h2 style="font-size:1.5rem;font-weight:600;color:var(--secondary-700);margin-top:1rem">No Events Scheduled</h2>
                <p class="text-secondary mt-1">Check back soon for upcoming events!</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
