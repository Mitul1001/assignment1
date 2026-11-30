<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn();
$message = '';
if ($count > 0) {
    $message = 'An administrator account already exists. For security, delete admin/setup.php now.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $message = 'Enter a name, valid email and password with at least 10 characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admin (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $message = 'Admin account created. Delete admin/setup.php now, then sign in.';
        $count = 1;
    }
}
$pageTitle = 'Initial admin setup';
$assetPrefix = '../';
$homeUrl = '../index.php';
$slideshowUrl = '../slideshow.php';
$adminUrl = 'login.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-wrap"><div class="auth-card"><span class="eyebrow">ONE-TIME SETUP</span><h1>Create administrator</h1>
<?php if ($message): ?><div class="alert info"><?= e($message) ?></div><?php endif; ?>
<?php if ($count === 0): ?><form method="post" class="stack-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Full name<input name="name" required maxlength="100"></label><label>Admin email<input name="email" type="email" required></label><label>Password (minimum 10 characters)<input name="password" type="password" minlength="10" required></label><button class="btn btn-primary btn-full">Create admin account</button></form><?php endif; ?>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
