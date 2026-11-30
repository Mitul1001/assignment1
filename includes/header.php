<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Visitor Moments';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Visitor Moments</title>
<link rel="stylesheet" href="<?= e($assetPrefix ?? '') ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= e($homeUrl ?? 'index.php') ?>"><span class="brand-mark">V</span><span>Visitor<span class="brand-light">Moments</span></span></a>
  <nav><a href="<?= e($homeUrl ?? 'index.php') ?>">Home</a><a href="<?= e($slideshowUrl ?? 'slideshow.php') ?>">Live display</a><a class="nav-cta" href="<?= e($adminUrl ?? 'admin/login.php') ?>">Admin</a></nav>
</header>
<main class="page-wrap">
<?php if ($flashMessage): ?>
<div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
<?php endif; ?>
