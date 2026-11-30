<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['photo_id'] ?? 0);
    $action = (string)($_POST['action'] ?? '');
    $stmt = $pdo->prepare('SELECT file_name FROM photos WHERE id = ?');
    $stmt->execute([$id]); $photo = $stmt->fetch();
    if ($photo && $action === 'approve') {
        $q = $pdo->prepare("UPDATE photos SET status='approved', approved_at=NOW() WHERE id=?"); $q->execute([$id]);
        flash('success', 'Photo approved and added to the slideshow.');
    } elseif ($photo && $action === 'reject') {
        $q = $pdo->prepare("UPDATE photos SET status='rejected' WHERE id=?"); $q->execute([$id]);
        flash('success', 'Photo rejected. It will not appear publicly.');
    } elseif ($photo && $action === 'delete') {
        $q = $pdo->prepare('DELETE FROM photos WHERE id=?'); $q->execute([$id]);
        $path = dirname(__DIR__) . '/uploads/' . basename($photo['file_name']);
        if (is_file($path)) unlink($path);
        flash('success', 'Photo permanently deleted.');
    }
    redirect('photos.php');
}
$filter = in_array($_GET['status'] ?? '', ['pending','approved','rejected'], true) ? $_GET['status'] : '';
$sql = "SELECT p.*, v.name AS visitor_name, v.email FROM photos p JOIN visitors v ON v.id=p.visitor_id";
if ($filter) $sql .= " WHERE p.status = " . $pdo->quote($filter);
$sql .= " ORDER BY p.created_at DESC";
$photos = $pdo->query($sql)->fetchAll();
$pageTitle='Photo moderation'; $assetPrefix='../'; $homeUrl='../index.php'; $slideshowUrl='../slideshow.php'; $adminUrl='dashboard.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-top"><div><span class="eyebrow">CONTENT MODERATION</span><h1>Photo submissions</h1><p>Review every photo before it reaches the public screen.</p></div><a class="btn btn-outline" href="dashboard.php">← Dashboard</a></div>
<div class="filter-row"><a class="<?= !$filter?'active':'' ?>" href="photos.php">All</a><a class="<?= $filter==='pending'?'active':'' ?>" href="?status=pending">Pending</a><a class="<?= $filter==='approved'?'active':'' ?>" href="?status=approved">Approved</a><a class="<?= $filter==='rejected'?'active':'' ?>" href="?status=rejected">Rejected</a></div>
<div class="photo-grid">
<?php foreach ($photos as $photo): ?><article class="photo-card"><img src="../uploads/<?= e(rawurlencode($photo['file_name'])) ?>" alt="Visitor upload"><div class="photo-info"><div class="photo-meta"><strong><?= e($photo['visitor_name']) ?></strong><span class="status <?= e($photo['status']) ?>"><?= e(ucfirst($photo['status'])) ?></span></div><small><?= e($photo['email']) ?></small><small><?= e(date('d M Y, h:i A', strtotime($photo['created_at']))) ?></small>
<div class="photo-actions">
<?php if ($photo['status'] !== 'approved'): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$photo['id'] ?>"><input type="hidden" name="action" value="approve"><button class="btn btn-small btn-primary">Approve</button></form><?php endif; ?>
<?php if ($photo['status'] !== 'rejected'): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$photo['id'] ?>"><input type="hidden" name="action" value="reject"><button class="btn btn-small btn-outline">Reject</button></form><?php endif; ?>
<form method="post" onsubmit="return confirm('Permanently delete this photo?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="photo_id" value="<?= (int)$photo['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-small btn-danger">Delete</button></form>
</div></div></article><?php endforeach; ?>
<?php if (!$photos): ?><div class="empty-admin">No photo submissions in this view.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
