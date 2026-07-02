<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

$auth = new Auth();
$error = '';

if ($auth->isAdmin()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if ($auth->login($email, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AI-Solutions</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background: linear-gradient(135deg,var(--primary-50),white,var(--secondary-50)); }
        .login-container { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:1rem; }
        .login-box { width:100%; max-width:400px; background:white; border-radius:1rem; box-shadow:0 10px 40px rgba(0,0,0,0.1); padding:2rem; }
        .login-header { text-align:center; margin-bottom:2rem; }
        .login-logo { display:flex; align-items:center; justify-content:center; gap:0.75rem; margin-bottom:1rem; font-size:1.5rem; font-weight:700; }
        .login-logo .logo-icon { width:48px; height:48px; }
        .demo-creds { background:var(--secondary-50); padding:1rem; border-radius:0.5rem; margin-top:1.5rem; text-align:center; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div class="login-logo">
                    <div class="logo-icon">AI</div>
                    <span>Solutions</span>
                </div>
                <h1 style="font-size:1.5rem;font-weight:700">Admin Login</h1>
                <p style="color:var(--secondary-600)">Sign in to access the admin panel</p>
            </div>

            <?php if ($error): ?>
            <div class="alert alert-error mb-3"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <?= csrfField() ?>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input" required placeholder="admin@ai-solutions.com">
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Sign In</button>
            </form>

            <div class="demo-creds">
                <p style="font-size:0.875rem;color:var(--secondary-600);margin-bottom:0.5rem">Demo credentials:</p>
                <code style="background:var(--secondary-100);padding:0.25rem 0.5rem;border-radius:0.25rem;font-size:0.875rem">admin@ai-solutions.com / admin123</code>
            </div>

            <div style="text-align:center;margin-top:1.5rem">
                <a href="../index.php" style="color:var(--primary-600)">Back to Website</a>
            </div>
        </div>
    </div>
</body>
</html>
