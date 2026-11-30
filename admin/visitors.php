<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$visitors = $pdo->query("SELECT v.*, COUNT(p.id) AS photo_count, SUM(p.status='approved') AS approved_count FROM visitors v LEFT JOIN photos p ON p.visitor_id=v.id GROUP BY v.id ORDER BY v.created_at DESC")->fetchAll();
$pageTitle='Visitors'; $assetPrefix='../'; $homeUrl='../index.php'; $slideshowUrl='../slideshow.php'; $adminUrl='dashboard.php';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-top"><div><span class="eyebrow">COMMUNITY</span><h1>Visitors</h1><p>Returning visitors are matched by their unique email address.</p></div><a class="btn btn-outline" href="dashboard.php">← Dashboard</a></div>
<div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Total photos</th><th>Approved</th><th>First visit</th></tr></thead><tbody>
<?php foreach ($visitors as $v): ?><tr><td><strong><?= e($v['name']) ?></strong></td><td><?= e($v['email']) ?></td><td><?= (int)$v['photo_count'] ?></td><td><?= (int)$v['approved_count'] ?></td><td><?= e(date('d M Y', strtotime($v['created_at']))) ?></td></tr><?php endforeach; ?>
<?php if (!$visitors): ?><tr><td colspan="5">No visitors registered yet.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
