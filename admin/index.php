<?php
require __DIR__ . '/includes/bootstrap.php';

$stats = $conn->query("SELECT
    (SELECT COUNT(*) FROM products WHERE status = 1) AS cars,
    (SELECT COALESCE(SUM(product_left), 0) FROM products WHERE status = 1) AS units,
    (SELECT COUNT(*) FROM products WHERE status = 1 AND product_left <= 1) AS low_stock,
    (SELECT COUNT(*) FROM orders) AS orders,
    (SELECT COALESCE(SUM(total_price), 0) FROM orders) AS revenue,
    (SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) AS revenue_30,
    (SELECT COUNT(*) FROM customer WHERE customer_role <> 'admin') AS customers")->fetch_assoc();

$recentOrders = $conn->query("SELECT o.order_id, o.product_name, o.quantity, o.total_price, o.order_date, c.customer_fname
    FROM orders o LEFT JOIN customer c ON c.customer_id = o.user_id ORDER BY o.order_date DESC, o.order_id DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
$recentMessages = $conn->query("SELECT id, name, subject, created_at, is_read FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$lowStock = $conn->query("SELECT product_id, product_title, product_left, product_img FROM products WHERE status = 1 AND product_left <= 1 ORDER BY product_left ASC, product_title LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$adminTitle = 'Dashboard';
$adminNav = 'dashboard';
require __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-page-head">
  <div>
    <h1>Welcome back</h1>
    <p>Here is what is happening at <?= e($site['name']) ?> today.</p>
  </div>
  <div class="actions">
    <a class="btn btn-outline" href="<?= url('admin/order.php') ?>"><?= icon('receipt', 'icon-sm') ?>View orders</a>
    <a class="btn btn-primary" href="<?= url('admin/add-post.php') ?>"><?= icon('plus', 'icon-sm') ?>Add a car</a>
  </div>
</div>

<div class="stats">
  <div class="stat-card"><div class="feature-icon"><?= icon('tag') ?></div><div><strong><?= money($stats['revenue_30']) ?></strong><span>Reserved, last 30 days</span></div></div>
  <div class="stat-card"><div class="feature-icon"><?= icon('receipt') ?></div><div><strong><?= (int) $stats['orders'] ?></strong><span>Orders all time</span></div></div>
  <div class="stat-card"><div class="feature-icon"><?= icon('car') ?></div><div><strong><?= (int) $stats['cars'] ?></strong><span><?= (int) $stats['units'] ?> units in stock</span></div></div>
  <div class="stat-card"><div class="feature-icon"><?= icon('users') ?></div><div><strong><?= (int) $stats['customers'] ?></strong><span>Customers</span></div></div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-head"><h2>Recent orders</h2><a class="small" href="<?= url('admin/order.php') ?>">View all</a></div>
    <?php if ($recentOrders): ?>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Order</th><th>Customer</th><th>Car</th><th class="text-right">Total</th><th>Date</th></tr></thead>
          <tbody>
            <?php foreach ($recentOrders as $o): ?>
              <tr>
                <td class="muted">#<?= (int) $o['order_id'] ?></td>
                <td><?= e($o['customer_fname'] ?? 'Deleted customer') ?></td>
                <td class="cell-title"><?= e($o['product_name']) ?><?= $o['quantity'] > 1 ? ' &times; ' . (int) $o['quantity'] : '' ?></td>
                <td class="text-right nowrap"><?= money($o['total_price']) ?></td>
                <td class="nowrap muted"><?= e(date('j M', strtotime($o['order_date']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="card-body muted">No orders yet. They will appear here as soon as customers reserve a car.</div>
    <?php endif; ?>
  </div>

  <div class="stack">
    <div class="card">
      <div class="card-head"><h2>Latest messages</h2><a class="small" href="<?= url('admin/messages.php') ?>">Inbox</a></div>
      <?php if ($recentMessages): ?>
        <div class="table-wrap">
          <table class="table">
            <tbody>
              <?php foreach ($recentMessages as $m): ?>
                <tr class="<?= $m['is_read'] ? '' : 'unread' ?>">
                  <td><span class="cell-title"><?= e($m['name']) ?></span><br><span class="muted small"><?= e($m['subject']) ?></span></td>
                  <td class="text-right muted small nowrap"><?= e(date('j M', strtotime($m['created_at']))) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="card-body muted">No messages yet.</div>
      <?php endif; ?>
    </div>

    <div class="card">
      <div class="card-head"><h2>Low stock</h2><span class="badge badge-warning"><?= (int) $stats['low_stock'] ?></span></div>
      <?php if ($lowStock): ?>
        <div class="table-wrap">
          <table class="table">
            <tbody>
              <?php foreach ($lowStock as $car): ?>
                <tr>
                  <td style="width:84px"><div class="thumb"><img src="<?= car_image_url($car['product_img']) ?>" alt=""></div></td>
                  <td class="cell-title"><a href="<?= url('admin/update-post.php?id=' . (int) $car['product_id']) ?>" style="color:inherit"><?= e($car['product_title']) ?></a></td>
                  <td class="text-right"><span class="badge <?= (int) $car['product_left'] === 0 ? 'badge-danger' : 'badge-warning' ?>"><?= (int) $car['product_left'] ?> left</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="card-body muted">Everything is well stocked.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/layout-footer.php'; ?>
