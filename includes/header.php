<?php
$adminView = $adminView ?? false;
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CIO · Blackout Control</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="icon" type="image/x-icon" href="<?= e(APP_BASE_URL) ?>/assets/img/callInout.png ?>">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(APP_BASE_URL) ?>/assets/css/style.css">
</head>

<body>
  <header class="topbar">
    <a class="brand" href="<?= $adminView ?  e(APP_BASE_URL) . '/admin/login.php' :  e(APP_BASE_URL) . '/' ?>">
      <span class="brand-mark">
        <img src="<?= e(APP_BASE_URL) ?>/assets/img/callInout.png ?>" alt="Logo">
      </span><span>Blackout<span class="brand-light">Control</span></span>
    </a>
    <div class="topbar-right">
      <?php if ($adminView && !empty($_SESSION['admin_username'])): ?>
        <a class="top-link user-chip" href="<?= e(APP_BASE_URL) ?>/logout.php">Se déconnecter</a>
      <?php elseif (!$adminView && !empty($_SESSION['agent_id'])): ?>
        <a class="top-link user-chip" href="<?= e(APP_BASE_URL) ?>/logout.php">Se déconnecter</a>
      <?php endif; ?>
    </div>
  </header>
  <main class="page-shell">