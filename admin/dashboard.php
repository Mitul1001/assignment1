<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$stats = [
 'visitors' => (int)$pdo->query('SELECT COUNT(*) FROM visitors')->fetchColumn(),
 'photos' => (int)$pdo->query('SELECT COUNT(*) FROM photos')->fetchColumn(),
 'pending' => (int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status='pending'")->fetchColumn(),
 'approved' => (int)$pdo->query("SELECT COUNT(*) FROM photos WHERE status='approved'")->fetchColumn()
];
$pageTitle = 'Dashboard';
$assetPrefix = '../'; $homeUrl='../index.php'; $slideshowUrl='../slideshow.php'; $adminUrl='dashboard.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-top"><div><span class="eyebrow">CONTROL CENTRE</span><h1>Good day, <?= e($_SESSION['admin_name'] ?? 'Admin') ?>.</h1><p>Manage your visitor community and public photo wall.</p></div><a class="btn btn-outline" href="logout.php">Sign out</a></div>
<div class="stats-grid">
<?php foreach (['visitors'=>'Visitors','photos'=>'Total photos','pending'=>'Awaiting review','approved'=>'Approved photos'] as $key=>$label): ?>
<div class="stat-card"><span><?= e($label) ?></span><strong><?= $stats[$key] ?></strong></div>
<?php endforeach; ?>
</div>
<div class="admin-grid">
<a class="admin-action" href="photos.php"><span class="action-icon">▧</span><strong>Review photos</strong><p>Approve, reject or delete visitor submissions.</p><span class="action-link">Manage photos →</span></a>
<a class="admin-action" href="visitors.php"><span class="action-icon">♙</span><strong>Visitors</strong><p>Browse visitor records and their upload history.</p><span class="action-link">View visitors →</span></a>
<a class="admin-action" href="settings.php"><span class="action-icon">⚙</span><strong>Slideshow settings</strong><p>Set how long each approved photo is displayed.</p><span class="action-link">Configure display →</span></a>
<a class="admin-action" href="../slideshow.php" target="_blank"><span class="action-icon">▣</span><strong>Open TV display</strong><p>Launch the public slideshow in a new tab.</p><span class="action-link">View slideshow →</span></a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
