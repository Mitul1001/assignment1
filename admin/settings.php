<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $duration = filter_var($_POST['slide_duration'] ?? null, FILTER_VALIDATE_INT);
    if ($duration === false || $duration < 2 || $duration > 30) {
        flash('error', 'Choose a slideshow duration between 2 and 30 seconds.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('slide_duration', ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
        $stmt->execute([(string)$duration]);
        flash('success', 'Slideshow settings saved.');
    }
    redirect('settings.php');
}
$duration = setting($pdo, 'slide_duration', '5');
$pageTitle='Slideshow settings'; $assetPrefix='../'; $homeUrl='../index.php'; $slideshowUrl='../slideshow.php'; $adminUrl='dashboard.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-top"><div><span class="eyebrow">DISPLAY CONFIGURATION</span><h1>Slideshow settings</h1><p>Control the pace of the visitor photo wall.</p></div><a class="btn btn-outline" href="dashboard.php">← Dashboard</a></div>
<div class="settings-card"><form method="post" class="stack-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Seconds per photo<select name="slide_duration"><?php for($i=2;$i<=30;$i++): ?><option value="<?= $i ?>" <?= (int)$duration===$i?'selected':'' ?>><?= $i ?> seconds</option><?php endfor; ?></select></label><p class="helper-text">The public slideshow reads this setting when its page is loaded. Refresh the TV display after changing the duration.</p><button class="btn btn-primary">Save settings</button></form></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
