<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireLogin();

$pdo = getDBConnection();
$settings = getSettings();
$currentUser = (new Auth())->getCurrentUser();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $messageType = 'error';
    } else {
        $action = $_POST['action'] ?? 'settings';

        if ($action === 'settings') {
            $siteName = sanitize($_POST['site_name'] ?? '');
            $tagline = sanitize($_POST['tagline'] ?? '');
            $contactEmail = sanitize($_POST['contact_email'] ?? '');
            $contactPhone = sanitize($_POST['contact_phone'] ?? '');
            $address = sanitize($_POST['address'] ?? '');

            if (!empty($settings['id'])) {
                $stmt = $pdo->prepare("UPDATE site_settings SET
                    site_name = ?,
                    tagline = ?,
                    contact_email = ?,
                    contact_phone = ?,
                    address = ?
                    WHERE id = ?");

                $saved = $stmt->execute([
                    $siteName,
                    $tagline,
                    $contactEmail,
                    $contactPhone,
                    $address,
                    $settings['id']
                ]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO site_settings (
                    site_name,
                    tagline,
                    contact_email,
                    contact_phone,
                    address
                ) VALUES (?, ?, ?, ?, ?)");

                $saved = $stmt->execute([
                    $siteName,
                    $tagline,
                    $contactEmail,
                    $contactPhone,
                    $address
                ]);
            }

            if (!empty($saved)) {
                $message = 'Settings updated successfully!';
                $messageType = 'success';
                $settings = getSettings();
            } else {
                $message = 'Failed to update settings';
                $messageType = 'error';
            }
        }

        if ($action === 'password') {
            $new_pass = $_POST['new_password'];
            $confirm_pass = $_POST['confirm_password'];

            if ($new_pass !== $confirm_pass) {
                $message = 'Passwords do not match';
                $messageType = 'error';
            } elseif (strlen($new_pass) < 6) {
                $message = 'Password must be at least 6 characters';
                $messageType = 'error';
            } else {
                $auth = new Auth();
                if ($auth->changePassword($currentUser['id'], $new_pass)) {
                    $message = 'Password changed successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to change password';
                    $messageType = 'error';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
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
                <h1>Site Settings</h1>
            </header>

            <main class="admin-content">
                <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?> mb-3"><?= $message ?></div>
                <?php endif; ?>

                <div style="max-width:600px">
                    <!-- Site Settings -->
                    <div class="admin-card" style="margin-bottom:1.5rem">
                        <div class="admin-card-header">
                            <h3>Site Settings</h3>
                        </div>
                        <div class="admin-card-body">
                            <form method="POST">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="settings">

                                <div class="form-group">
                                    <label class="form-label">Site Name</label>
                                    <input type="text" name="site_name" class="form-input"
                                        value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Tagline</label>
                                    <input type="text" name="tagline" class="form-input"
                                        value="<?= htmlspecialchars($settings['tagline'] ?? '') ?>">
                                </div>

                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                                    <div class="form-group">
                                        <label class="form-label">Contact Email</label>
                                        <input type="email" name="contact_email" class="form-input"
                                            value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Contact Phone</label>
                                        <input type="tel" name="contact_phone" class="form-input"
                                            value="<?= htmlspecialchars($settings['contact_phone'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" rows="2" class="form-input form-textarea"><?= htmlspecialchars($settings['address'] ?? '') ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="admin-card" style="margin-bottom:1.5rem">
                        <div class="admin-card-header">
                            <h3>Change Password</h3>
                        </div>
                        <div class="admin-card-body">
                            <form method="POST">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="password">

                                <div class="form-group">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-input" minlength="6" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-input" minlength="6" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Update Password</button>
                            </form>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="admin-card" style="background:#fee2e2;border:1px solid #fecaca">
                        <div class="admin-card-header">
                            <h3 style="color:#991b1b">Danger Zone</h3>
                        </div>
                        <div class="admin-card-body">
                            <p style="color:#b91c1c;font-size:0.875rem;margin-bottom:1rem">
                                These actions are irreversible. Please be careful.
                            </p>
                            <button class="btn" style="background:#dc2626;color:white" onclick="alert('This action is disabled for safety.')">
                                Reset All Content
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="admin.js"></script>
</body>
</html>
