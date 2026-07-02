<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$inquiriesObj = new Inquiries();
$inquiries = $inquiriesObj->getAll();

$status = $_GET['status'] ?? 'all';
$search = $_GET['search'] ?? '';

if ($status !== 'all') {
    $inquiries = array_filter($inquiries, fn($i) => $i['status'] === $status);
}

if ($search) {
    $inquiries = array_filter($inquiries, function($i) use ($search) {
        return stripos($i['name'], $search) !== false ||
               stripos($i['email'], $search) !== false ||
               stripos($i['company_name'], $search) !== false ||
               stripos($i['job_title'], $search) !== false ||
               stripos($i['job_details'], $search) !== false;
    });
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? 0;

    if ($action === 'update_status' && $id) {
        $newStatus = $_POST['status'];
        $inquiriesObj->updateStatus($id, $newStatus);
        header('Location: inquiries.php?' . http_build_query($_GET));
        exit;
    }

    if ($action === 'delete' && $id) {
        $inquiriesObj->delete($id);
        header('Location: inquiries.php?' . http_build_query($_GET));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiries - Admin Panel</title>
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
                <h1>Manage Inquiries</h1>
            </header>

            <main class="admin-content">
                <!-- Filters -->
                <div class="admin-card" style="margin-bottom:1.5rem">
                    <div class="admin-card-body">
                        <form method="GET" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center">
                            <div style="flex:1;min-width:200px;position:relative">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--secondary-400)" stroke-width="2" style="position:absolute;left:12px;top:50%;transform:translateY(-50%)"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search inquiries..." style="padding-left:40px" class="form-input">
                            </div>
                            <select name="status" class="form-input form-select" style="width:auto">
                                <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>All Status</option>
                                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="read" <?= $status === 'read' ? 'selected' : '' ?>>Read</option>
                                <option value="responded" <?= $status === 'responded' ? 'selected' : '' ?>>Responded</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="inquiries.php" class="btn btn-secondary">Reset</a>
                        </form>
                    </div>
                </div>

                <!-- Inquiries List -->
                <div class="admin-card">
                    <?php if (count($inquiries) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Job Title</th>
                                <th>Country</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th style="width:190px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($inquiries as $inq): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($inq['name']) ?></strong>
                                    <div style="font-size:0.8rem;color:var(--secondary-500)"><?= htmlspecialchars($inq['email']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($inq['company_name']) ?></td>
                                <td><?= htmlspecialchars($inq['job_title']) ?></td>
                                <td><?= htmlspecialchars($inq['country']) ?></td>
                                <td><span class="status-badge status-<?= $inq['status'] ?>"><?= ucfirst($inq['status']) ?></span></td>
                                <td style="font-size:0.875rem;color:var(--secondary-500)"><?= formatDateShort($inq['created_at']) ?></td>
                                <td>
                                    <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
                                        <button type="button" class="action-btn action-btn-view" onclick="openModal('inq-modal-<?= $inq['id'] ?>')">View</button>
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $inq['status'] === 'pending' ? 'read' : 'responded' ?>">
                                            <button type="submit" class="action-btn action-btn-view" onclick="return confirm('Update status?')">
                                                <?php if ($inq['status'] === 'pending'): ?>
                                                Mark Read
                                                <?php elseif ($inq['status'] === 'read'): ?>
                                                Responded
                                                <?php else: ?>
                                                Pending
                                                <?php endif; ?>
                                            </button>
                                        </form>
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                                            <button type="submit" class="action-btn action-btn-delete" onclick="return confirmDelete()">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Inquiry Detail Modals -->
                    <?php foreach ($inquiries as $inq): ?>
                    <div class="modal-overlay" id="inq-modal-<?= $inq['id'] ?>">
                        <div class="modal">
                            <div class="modal-header">
                                <h3>Inquiry from <?= htmlspecialchars($inq['name']) ?></h3>
                                <button class="modal-close" onclick="closeModal('inq-modal-<?= $inq['id'] ?>')">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Name:</strong> <?= htmlspecialchars($inq['name']) ?></p>
                                <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($inq['email']) ?>"><?= htmlspecialchars($inq['email']) ?></a></p>
                                <p><strong>Phone:</strong> <?= htmlspecialchars($inq['phone']) ?></p>
                                <p><strong>Company:</strong> <?= htmlspecialchars($inq['company_name']) ?></p>
                                <p><strong>Country:</strong> <?= htmlspecialchars($inq['country']) ?></p>
                                <p><strong>Job Title:</strong> <?= htmlspecialchars($inq['job_title']) ?></p>
                                <p><strong>Job Details:</strong><br><?= nl2br(htmlspecialchars($inq['job_details'])) ?></p>
                                <p style="margin-top:1rem;font-size:0.8rem;color:var(--secondary-500)">Submitted <?= formatDateShort($inq['created_at']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <div style="padding:3rem;text-align:center;color:var(--secondary-500)">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <p style="margin-top:1rem">No inquiries found</p>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
