<?php
$pageTitle = $pageTitle ?? 'OpenForge';
$viewer = current_user();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101827">
  <meta name="description" content="OpenForge is a home for open-source projects, maintainers and contributors.">
  <title><?= e($pageTitle) ?> · <?= e(app_config('app_name', 'OpenForge')) ?></title>
  <link rel="stylesheet" href="assets/css/app.css?v=1.0.0">
  <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
</head>
<body>
<header class="site-header">
  <div class="nav-wrap">
    <a class="brand" href="index.php" aria-label="OpenForge home"><span class="brand-mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3 28 10v12l-12 7L4 22V10L16 3Z"/><path d="m10 13 6-4 6 4v7l-6 4-6-4v-7Z"/></svg></span><span>OpenForge</span></a>
    <button class="mobile-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="explore.php">Explore</a>
      <a href="index.php#how-it-works">How it works</a>
      <?php if ($viewer): ?><a href="dashboard.php">Dashboard</a><?php endif; ?>
    </nav>
    <div class="nav-actions">
      <?php if ($viewer): ?>
        <a class="nav-user" href="profile.php?u=<?= e($viewer['username']) ?>"><span class="avatar avatar-small"><?= e(initials($viewer['display_name'])) ?></span><span><?= e($viewer['username']) ?></span></a>
        <a class="button button-small button-ghost" href="settings.php">Settings</a><a class="button button-small button-ghost" href="logout.php">Sign out</a>
      <?php else: ?>
        <a class="button button-small button-ghost" href="login.php">Sign in</a>
        <a class="button button-small button-primary" href="register.php">Create account</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="site-main">
<?php foreach (take_flashes() as $notice): ?>
  <div class="flash flash-<?= e($notice['type']) ?>" role="status"><span><?= e($notice['message']) ?></span><button type="button" class="flash-close" aria-label="Dismiss">×</button></div>
<?php endforeach; ?>
