<?php
$pageTitle = $pageTitle ?? 'School Activities Portal';
$adminLayout = $adminLayout ?? false;
$assetPrefix = $adminLayout ? '../' : ($assetPrefix ?? '');
$flash = get_flash();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | School Activities Portal</title>
  <meta name="description" content="Discover school news, events and student activities.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= $assetPrefix ?>assets/css/style.css" rel="stylesheet">
</head>

<body class="<?= $adminLayout ? 'admin-body' : '' ?>">
  <?php if ($adminLayout): ?>
    <div class="admin-shell">
      <aside class="admin-sidebar">
        <a class="brand brand-admin" href="index.php"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span>Campus<span class="brand-light">Connect</span><small>ADMIN PANEL</small></span></a>
        <div class="sidebar-label">WORKSPACE</div>
        <nav class="admin-nav">
          <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i> Overview</a>
          <a href="posts.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['posts.php', 'post_form.php']) ? 'active' : '' ?>"><i class="bi bi-calendar-event"></i> Activities</a>
          <a href="categories.php" class="<?= basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : '' ?>"><i class="bi bi-tags"></i> Categories</a>
          <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View website</a>
        </nav>
        <div class="sidebar-bottom">
          <div class="admin-mini"><span class="avatar"><i class="bi bi-person-fill"></i></span><span><b>Admin workspace</b><small>Manage portal content</small></span></div>
        </div>
      </aside>
      <main class="admin-main">
        <header class="admin-topbar">
          <div><span class="eyebrow">SCHOOL ACTIVITIES PORTAL</span>
            <h1><?= e($pageHeading ?? 'Dashboard') ?></h1>
          </div><a class="btn btn-primary rounded-pill px-4" href="post_form.php"><i class="bi bi-plus-lg me-2"></i>New activity</a>
        </header>
        <div class="admin-content">
        <?php else: ?>
          <nav class="navbar navbar-expand-lg navbar-light site-nav sticky-top">
            <div class="container">
              <a class="navbar-brand brand" href="index.php"><span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span><span>Campus<span class="brand-light">Connect</span><small>SCHOOL ACTIVITIES PORTAL</small></span></a>
              <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
              <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                  <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                  <li class="nav-item"><a class="nav-link" href="activities.php">Activities</a></li>
                  <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                  <li class="nav-item"><a class="btn btn-primary rounded-pill px-4 ms-lg-2" href="admin/index.php"><i class="bi bi-speedometer2 me-1"></i>Admin</a></li>
                </ul>
              </div>
            </div>
          </nav>
        <?php endif; ?>
        <?php if ($flash): ?>
          <div class="container <?= $adminLayout ? 'admin-flash-wrap' : 'mt-3' ?>">
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert"><?= e($flash['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
          </div>
        <?php endif; ?>