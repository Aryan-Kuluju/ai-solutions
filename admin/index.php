<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$currentUser = (new Auth())->getCurrentUser();

// Dashboard stats
$inquiries = new Inquiries();
$feedback = new Feedback();
$articles = new Articles();
$events = new Events();
$gallery = new Gallery();
$services = new Services();

$stats = [
    'total_inquiries' => $inquiries->getCount(),
    'pending_inquiries' => $inquiries->getCount('pending'),
    'total_feedback' => count($feedback->getAll()),
    'pending_feedback' => count($feedback->getAll(false)),
    'total_articles' => count($articles->getAll()),
    'total_events' => count($events->getAll()),
    'total_gallery' => count($gallery->getAll()),
    'total_services' => count($services->getAll()),
];

$recentInquiries = $inquiries->getAll();
$recentInquiries = array_slice($recentInquiries, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <div class="admin-main">
            <header class="admin-header">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
                </button>
                <h1>Dashboard</h1>
                <span style="color:var(--secondary-500)"><?= date('l, F j, Y') ?></span>
            </header>

            <main class="admin-content">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <h2>Welcome back, <?= htmlspecialchars($currentUser['name'] ?? 'Admin') ?>!</h2>
                    <p>Here's what's happening with your website today.</p>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:var(--primary-100);color:var(--primary-600)">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['total_inquiries'] ?></div>
                        <div class="stat-label">Total Inquiries</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:var(--warning);color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['pending_inquiries'] ?></div>
                        <div class="stat-label">Pending Inquiries</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:var(--success);color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['total_feedback'] ?></div>
                        <div class="stat-label">Customer Reviews</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:var(--accent-600);color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['total_articles'] ?></div>
                        <div class="stat-label">Articles</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:#ec4899;color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['total_events'] ?></div>
                        <div class="stat-label">Events</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:#14b8a6;color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['total_gallery'] ?></div>
                        <div class="stat-label">Gallery Images</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:#8b5cf6;color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['total_services'] ?></div>
                        <div class="stat-label">Services</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon" style="background:var(--error);color:white">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        </div>
                        <div class="stat-number"><?= $stats['pending_feedback'] ?></div>
                        <div class="stat-label">Pending Reviews</div>
                    </div>
                </div>

                <!-- Recent Inquiries -->
                <div class="card" style="margin-top:2rem">
                    <div style="padding:1.5rem;border-bottom:1px solid var(--secondary-200)">
                        <h3 style="font-size:1.125rem;font-weight:600">Recent Inquiries</h3>
                    </div>
                    <?php if (count($recentInquiries) > 0): ?>
                    <div style="padding:0">
                        <?php foreach ($recentInquiries as $inq): ?>
                        <div style="padding:1rem 1.5rem;border-bottom:1px solid var(--secondary-100);display:flex;justify-content:space-between;align-items:start">
                            <div>
                                <div style="font-weight:500"><?= htmlspecialchars($inq['name']) ?> <span style="font-weight:400;color:var(--secondary-500)">&middot; <?= htmlspecialchars($inq['company_name']) ?></span></div>
                                <div style="font-size:0.875rem;color:var(--secondary-500)"><?= htmlspecialchars($inq['email']) ?> &middot; <?= htmlspecialchars($inq['job_title']) ?></div>
                                <p style="font-size:0.875rem;color:var(--secondary-600);margin-top:0.5rem"><?= htmlspecialchars(mb_strimwidth($inq['job_details'], 0, 100, '...')) ?></p>
                            </div>
                            <div style="text-align:right">
                                <span class="status-badge status-<?= $inq['status'] ?>"><?= ucfirst($inq['status']) ?></span>
                                <div style="font-size:0.75rem;color:var(--secondary-400);margin-top:0.5rem"><?= formatDateShort($inq['created_at']) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div style="padding:3rem;text-align:center;color:var(--secondary-500)">
                        No inquiries yet
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-2" style="margin-top:2rem;gap:1.5rem">
                    <div class="card" style="padding:1.5rem">
                        <h3 style="font-size:1.125rem;font-weight:600;margin-bottom:1rem">Quick Actions</h3>
                        <ul style="list-style:none;color:var(--secondary-600)">
                            <li style="padding:0.5rem 0">Add a new article</li>
                            <li style="padding:0.5rem 0">Upload gallery images</li>
                            <li style="padding:0.5rem 0">Create an event</li>
                            <li style="padding:0.5rem 0">Review feedback</li>
                        </ul>
                    </div>
                    <div class="card" style="padding:1.5rem">
                        <h3 style="font-size:1.125rem;font-weight:600;margin-bottom:1rem">System Info</h3>
                        <div style="display:flex;justify-content:space-between;color:var(--secondary-600);padding:0.5rem 0;border-bottom:1px solid var(--secondary-100)">
                            <span>Website Version</span>
                            <span style="font-weight:500">1.0.0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;color:var(--secondary-600);padding:0.5rem 0;border-bottom:1px solid var(--secondary-100)">
                            <span>Last Updated</span>
                            <span style="font-weight:500"><?= date('M j, Y') ?></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;color:var(--secondary-600);padding:0.5rem 0">
                            <span>Database</span>
                            <span style="color:var(--success);font-weight:500">Connected</span>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
