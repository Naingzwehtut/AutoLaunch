<?php
// Shared page header. Set $pageTitle, $pageDescription and $activeNav before including.
$pageTitle = $pageTitle ?? '';
$pageDescription = $pageDescription ?? $site['tagline'];
$activeNav = $activeNav ?? '';
$navItems = [
    'home' => ['Home', 'index.php'],
    'cars' => ['Browse cars', 'cars.php'],
    'about' => ['About', 'about.php'],
    'contact' => ['Contact', 'contact.php'],
];
$cartCount = cart_count();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ? $pageTitle . ' | ' . $site['name'] : $site['name'] . ' | Find your next car') ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta property="og:title" content="<?= e($pageTitle ?: $site['name']) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta name="theme-color" content="#0b1a3a">
  <link rel="icon" type="image/png" href="<?= url('images/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/app.css') ?>?v=<?= filemtime(__DIR__ . '/../../css/app.css') ?>">
</head>
<body>
<a class="sr-only" href="#main">Skip to content</a>

<div class="topbar">
  <div class="container">
    <div class="topbar-list">
      <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $site['phone'])) ?>"><?= icon('phone', 'icon-sm') ?><?= e($site['phone']) ?></a>
      <a class="hide-sm" href="mailto:<?= e($site['email']) ?>"><?= icon('mail', 'icon-sm') ?><?= e($site['email']) ?></a>
    </div>
    <div class="topbar-list">
      <span class="hide-sm"><?= icon('clock', 'icon-sm') ?><?= e($site['hours']) ?></span>
      <?php if (is_admin()): ?>
        <a href="<?= url('admin/index.php') ?>"><?= icon('dashboard', 'icon-sm') ?>Admin panel</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<header class="site-header">
  <div class="container">
    <a class="logo" href="<?= url('index.php') ?>" aria-label="<?= e($site['name']) ?> home">
      <img src="<?= logo_url() ?>" alt="">
      <span><?= e($site['name']) ?></span>
    </a>

    <nav class="main-nav" aria-label="Main">
      <?php foreach ($navItems as $key => [$label, $href]): ?>
        <a href="<?= url($href) ?>" class="<?= $activeNav === $key ? 'is-active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>

    <form class="header-search" action="<?= url('cars.php') ?>" method="get" role="search">
      <?= icon('search') ?>
      <label class="sr-only" for="header-q">Search cars</label>
      <input id="header-q" type="search" name="q" placeholder="Search make or model" value="<?= e($_GET['q'] ?? '') ?>">
    </form>

    <div class="header-actions">
      <?php if ($user): ?>
        <a class="header-action hide-md" href="<?= url('profile.php') ?>"><?= icon('user') ?><span class="label-text"><?= e(strtok($user['customer_fname'], ' ')) ?></span></a>
      <?php else: ?>
        <a class="header-action hide-md" href="<?= url('login.php') ?>"><?= icon('user') ?><span class="label-text">Sign in</span></a>
      <?php endif; ?>
      <a class="header-action" href="<?= url('cart.php') ?>" aria-label="Cart, <?= $cartCount ?> items">
        <?= icon('cart') ?>
        <?php if ($cartCount): ?><span class="count"><?= $cartCount ?></span><?php endif; ?>
        <span class="label-text hide-md">Cart</span>
      </a>
      <button class="btn btn-ghost btn-icon menu-toggle" type="button" data-drawer-open aria-label="Open menu"><?= icon('menu') ?></button>
    </div>
  </div>
</header>

<div class="mobile-drawer" data-drawer>
  <div class="scrim" data-drawer-close></div>
  <div class="panel" role="dialog" aria-label="Menu">
    <div class="panel-head">
      <a class="logo" href="<?= url('index.php') ?>"><img src="<?= logo_url() ?>" alt=""><?= e($site['name']) ?></a>
      <button class="btn btn-ghost btn-icon" type="button" data-drawer-close aria-label="Close menu"><?= icon('close') ?></button>
    </div>
    <form action="<?= url('cars.php') ?>" method="get">
      <?= icon('search') ?>
      <input type="search" name="q" placeholder="Search make or model" aria-label="Search cars">
    </form>
    <?php foreach ($navItems as $key => [$label, $href]): ?>
      <a class="nav-link <?= $activeNav === $key ? 'is-active' : '' ?>" href="<?= url($href) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
    <a class="nav-link" href="<?= url('cart.php') ?>"><?= icon('cart') ?>Cart<?= $cartCount ? ' (' . $cartCount . ')' : '' ?></a>
    <?php if ($user): ?>
      <a class="nav-link" href="<?= url('profile.php') ?>"><?= icon('user') ?>My account</a>
      <?php if (is_admin()): ?><a class="nav-link" href="<?= url('admin/index.php') ?>"><?= icon('dashboard') ?>Admin panel</a><?php endif; ?>
      <a class="nav-link" href="<?= url('logout.php') ?>"><?= icon('logout') ?>Sign out</a>
    <?php else: ?>
      <a class="nav-link" href="<?= url('login.php') ?>"><?= icon('user') ?>Sign in</a>
      <a class="nav-link" href="<?= url('signup.php') ?>"><?= icon('plus') ?>Create account</a>
    <?php endif; ?>
  </div>
</div>

<main id="main">
<?php $flashes = take_flashes(); if ($flashes): ?>
  <div class="container">
    <div class="flash-stack" role="status">
      <?php foreach ($flashes as $f): $type = in_array($f['type'], ['success', 'error', 'info', 'warning'], true) ? $f['type'] : 'info'; ?>
        <div class="alert alert-<?= $type ?>"><?= icon($type === 'success' ? 'check-circle' : ($type === 'error' ? 'alert' : 'info')) ?><div><?= e($f['message']) ?></div></div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>
