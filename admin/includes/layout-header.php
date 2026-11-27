<?php
// Admin page header with sidebar. Set $adminTitle and $adminNav before including.
$adminTitle = $adminTitle ?? 'Dashboard';
$adminNav = $adminNav ?? '';
$unread = admin_unread_messages();
$me = current_user();
$links = [
    'Overview' => [
        'dashboard' => ['Dashboard', 'admin/index.php', 'dashboard'],
    ],
    'Store' => [
        'cars' => ['Cars', 'admin/post.php', 'car'],
        'orders' => ['Orders', 'admin/order.php', 'receipt'],
        'customers' => ['Customers', 'admin/users.php', 'users'],
        'messages' => ['Messages', 'admin/messages.php', 'inbox'],
    ],
    'Setup' => [
        'settings' => ['Settings', 'admin/settings.php', 'settings'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($adminTitle) ?> | <?= e($site['name']) ?> Admin</title>
  <link rel="icon" type="image/png" href="<?= url('images/favicon.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/app.css') ?>?v=<?= filemtime(__DIR__ . '/../../css/app.css') ?>">
  <link rel="stylesheet" href="<?= url('css/admin.css') ?>?v=<?= filemtime(__DIR__ . '/../../css/admin.css') ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="admin-sidebar" id="admin-sidebar">
    <a class="logo" href="<?= url('admin/index.php') ?>"><img src="<?= logo_url() ?>" alt=""><span><?= e($site['name']) ?><small>Admin</small></span></a>
    <nav class="admin-nav" aria-label="Admin">
      <?php foreach ($links as $group => $items): ?>
        <span class="admin-nav-label"><?= e($group) ?></span>
        <?php foreach ($items as $key => [$label, $href, $icon]): ?>
          <a href="<?= url($href) ?>" class="<?= $adminNav === $key ? 'is-active' : '' ?>">
            <?= icon($icon) ?><?= e($label) ?>
            <?php if ($key === 'messages' && $unread): ?><span class="pill"><?= $unread ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar-foot admin-nav">
      <a href="<?= url('index.php') ?>" target="_blank" rel="noopener"><?= icon('external') ?>View store</a>
      <a href="<?= url('admin/logout.php') ?>"><?= icon('logout') ?>Sign out</a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="btn btn-ghost btn-icon admin-menu" type="button" data-toggle-target="#admin-sidebar" aria-label="Menu"><?= icon('menu') ?></button>
      <strong style="color:var(--ink)"><?= e($adminTitle) ?></strong>
      <div class="admin-user">
        <span class="avatar"><?= e(mb_strtoupper(mb_substr($me['customer_fname'] ?? 'A', 0, 1))) ?></span>
        <span class="hide-sm"><?= e($me['customer_fname'] ?? 'Admin') ?></span>
      </div>
    </header>
    <div class="admin-content">
      <?php foreach (take_flashes() as $f): $type = in_array($f['type'], ['success', 'error', 'info', 'warning'], true) ? $f['type'] : 'info'; ?>
        <div class="alert alert-<?= $type ?>"><?= icon($type === 'success' ? 'check-circle' : ($type === 'error' ? 'alert' : 'info')) ?><div><?= e($f['message']) ?></div></div>
      <?php endforeach; ?>
