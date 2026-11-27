<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf('admin/order.php');
    $orderId = (int) ($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->bind_param('i', $orderId);
    $stmt->execute();
    flash('success', 'Order #' . $orderId . ' was deleted.');
    redirect('admin/order.php');
}

$q = trim((string) ($_GET['q'] ?? ''));
$like = '%' . $q . '%';
$stmt = $conn->prepare("SELECT o.*, c.customer_fname, c.customer_email, c.customer_phone
    FROM orders o LEFT JOIN customer c ON c.customer_id = o.user_id
    WHERE ? = '' OR o.product_name LIKE ? OR c.customer_fname LIKE ? OR c.customer_email LIKE ?
    ORDER BY o.order_date DESC, o.order_id DESC");
$stmt->bind_param('ssss', $q, $like, $like, $like);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$sum = array_sum(array_column($orders, 'total_price'));

$adminTitle = 'Orders';
$adminNav = 'orders';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div><h1>Orders</h1><p><?= count($orders) ?> <?= count($orders) === 1 ? 'reservation' : 'reservations' ?> worth <?= money($sum) ?>.</p></div>
</div>

<div class="card">
  <form class="toolbar" method="get" action="<?= url('admin/order.php') ?>">
    <div class="search"><?= icon('search', 'icon-sm') ?><input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Search car or customer" aria-label="Search orders"></div>
    <button class="btn btn-outline btn-sm" type="submit">Search</button>
  </form>
  <?php if ($orders): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Order</th><th>Car</th><th>Customer</th><th class="text-right">Qty</th><th class="text-right">Total</th><th>Date</th><th class="text-right"></th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td class="muted">#<?= (int) $o['order_id'] ?></td>
              <td class="cell-title"><?= e($o['product_name']) ?><br><span class="muted small"><?= money($o['product_price']) ?> each</span></td>
              <td><?php if ($o['customer_fname']): ?><?= e($o['customer_fname']) ?><br><a class="small" href="mailto:<?= e($o['customer_email']) ?>"><?= e($o['customer_email']) ?></a><?= $o['customer_phone'] ? '<br><span class="muted small">' . e($o['customer_phone']) . '</span>' : '' ?><?php else: ?><span class="muted">Deleted customer</span><?php endif; ?></td>
              <td class="text-right"><?= (int) $o['quantity'] ?></td>
              <td class="text-right nowrap"><strong style="color:var(--ink)"><?= money($o['total_price']) ?></strong></td>
              <td class="nowrap"><?= e(date('j M Y, H:i', strtotime($o['order_date']))) ?></td>
              <td>
                <div class="actions">
                  <form method="post" action="<?= url('admin/order.php') ?>" data-confirm="Delete order #<?= (int) $o['order_id'] ?>?">
                    <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $o['order_id'] ?>">
                    <button class="btn btn-soft-danger btn-xs" type="submit" title="Delete order"><?= icon('trash', 'icon-sm') ?></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="card-body"><div class="empty-state" style="border:0"><div class="empty-icon"><?= icon('receipt', 'icon-lg') ?></div><h2>No orders<?= $q !== '' ? ' found' : ' yet' ?></h2><p>Reservations from the store will appear here.</p></div></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
