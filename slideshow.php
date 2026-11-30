<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Live photo wall';
$assetPrefix = '';
$homeUrl = 'index.php';
$slideshowUrl = 'slideshow.php';
$adminUrl = 'admin/login.php';
require __DIR__ . '/includes/header.php';
$duration = max(2, min(30, (int)setting($pdo, 'slide_duration', '5')));
?>
<section class="display-intro"><span class="eyebrow">LIVE COMMUNITY WALL</span><h1>Moments worth remembering.</h1><p>Approved visitor photos appear here automatically.</p></section>
<div class="slideshow-shell" id="slideshow" data-duration="<?= $duration ?>">
  <div class="slide-stage" id="slideStage"><div class="empty-state"><div class="empty-icon">✦</div><h2>Your memories will appear here</h2><p>There are no approved photos yet. Check back soon.</p></div></div>
  <div class="slide-footer"><span class="live-indicator"><i></i> LIVE DISPLAY</span><span id="slideCounter">Waiting for photos</span><span><?= $duration ?> sec per photo</span></div>
</div>
<script src="assets/js/slideshow.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
