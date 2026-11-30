<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) redirect('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, name, password_hash FROM admin WHERE email = ? AND is_active = 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('dashboard.php');
    }
    flash('error', 'Invalid email or password.');
}
$pageTitle = 'Admin login';
$assetPrefix = '../';
$homeUrl = '../index.php';
$slideshowUrl = '../slideshow.php';
$adminUrl = 'login.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">SECURE AREA</span><h1>Administrator login</h1><p>Sign in to moderate photos and manage your display.</p>
<form method="post" class="stack-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-primary btn-full">Sign in →</button></form>
<p class="privacy-note">First-time setup? Open <code>admin/setup.php</code> once, create your admin account, then delete that setup file.</p></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
