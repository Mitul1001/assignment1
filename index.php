<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Share your moments';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">WELCOME · SHARE · REMEMBER</span>
    <h1>Every visit has a<br><span>story worth sharing.</span></h1>
    <p>Add your favourite photos to our visitor wall. With your permission, approved moments appear on the live display for everyone to enjoy.</p>
    <div class="hero-points"><span>✓ Quick photo upload</span><span>✓ Returning visitors welcome</span><span>✓ Consent-first sharing</span></div>
  </div>
  <div class="upload-card">
    <div class="card-heading"><div><span class="eyebrow">VISITOR UPLOAD</span><h2>Share your photos</h2></div><span class="step-pill">01 / 02</span></div>
    <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label>Your name<input name="name" type="text" maxlength="100" required placeholder="e.g. Alex Morgan"></label>
      <label>Email address<input name="email" type="email" maxlength="190" required placeholder="you@example.com"><small>We use your email to recognize returning visitors.</small></label>
      <label class="file-drop"><input type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple required><span class="file-icon">＋</span><strong>Choose your photos</strong><span>JPG, PNG or WEBP · Up to 5 MB each · Max 10 files per submission</span></label>
      <label class="consent"><input type="checkbox" name="consent" value="1" required><span>I agree that these photos may be shown on the public visitor slideshow. I confirm I have permission from people pictured.</span></label>
      <button class="btn btn-primary btn-full" type="submit">Upload my photos <span>→</span></button>
    </form>
    <p class="privacy-note">Your photos are reviewed by an administrator before appearing publicly. You may request removal.</p>
  </div>
</section>
<section class="feature-strip">
  <div><span class="feature-number">01</span><strong>Upload in seconds</strong><p>Share multiple memories in one visit.</p></div>
  <div><span class="feature-number">02</span><strong>Come back anytime</strong><p>Your approved photo history stays connected to your email.</p></div>
  <div><span class="feature-number">03</span><strong>Celebrate together</strong><p>Approved photos rotate on the live display.</p></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
