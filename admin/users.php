<?php
require __DIR__ . '/includes/bootstrap.php';

$q = trim((string) ($_GET['q'] ?? ''));
$like = '%' . $q . '%';
$stmt = $conn->prepare("SELECT c.*, COUNT(o.order_id) AS order_count, COALESCE(SUM(o.total_price), 0) AS spent
    FROM customer c LEFT JOIN orders o ON o.user_id = c.customer_id
    WHERE ? = '' OR c.customer_fname LIKE ? OR c.customer_email LIKE ? OR c.customer_phone LIKE ?
    GROUP BY c.customer_id ORDER BY c.customer_id DESC");
$stmt->bind_param('ssss', $q, $like, $like, $like);
$stmt->execute();
$customers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$adminTitle = 'Customers';
$adminNav = 'customers';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div><h1>Customers</h1><p><?= count($customers) ?> <?= count($customers) === 1 ? 'account' : 'accounts' ?><?= $q !== '' ? ' matching "' . e($q) . '"' : '' ?>.</p></div>
</div>

<div class="card">
  <form class="toolbar" method="get" action="<?= url('admin/users.php') ?>">
    <div class="search"><?= icon('search', 'icon-sm') ?><input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email or phone" aria-label="Search customers"></div>
    <button class="btn btn-outline btn-sm" type="submit">Search</button>
  </form>
  <?php if ($customers): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Customer</th><th>Phone</th><th>Address</th><th>Role</th><th class="text-right">Orders</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($customers as $c): $isMe = (int) $c['customer_id'] === current_user_id(); ?>
            <tr>
              <td>
                <div style="display:flex;gap:12px;align-items:center">
                  <span class="avatar" style="width:36px;height:36px;font-size:.85rem"><?= e(mb_strtoupper(mb_substr($c['customer_fname'], 0, 1))) ?></span>
                  <div><span class="cell-title"><?= e($c['customer_fname']) ?></span><?= $isMe ? ' <span class="muted small">(you)</span>' : '' ?><br><a class="small" href="mailto:<?= e($c['customer_email']) ?>"><?= e($c['customer_email']) ?></a></div>
                </div>
              </td>
              <td class="nowrap"><?= e($c['customer_phone']) ?></td>
              <td class="muted"><?= e($c['customer_address']) ?></td>
              <td><?= $c['customer_role'] === 'admin' ? '<span class="badge badge-dark">Admin</span>' : '<span class="badge">Customer</span>' ?></td>
              <td class="text-right nowrap"><?= (int) $c['order_count'] ?><?= $c['order_count'] ? '<br><span class="muted small">' . money($c['spent']) . '</span>' : '' ?></td>
              <td>
                <div class="actions">
                  <a class="btn btn-outline btn-xs" href="<?= url('admin/update-user.php?id=' . (int) $c['customer_id']) ?>"><?= icon('edit', 'icon-sm') ?>Edit</a>
                  <?php if (!$isMe): ?>
                    <form method="post" action="<?= url('admin/remove-user.php') ?>" data-confirm="Delete <?= e($c['customer_fname']) ?>'s account? This cannot be undone.">
                      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['customer_id'] ?>">
                      <button class="btn btn-soft-danger btn-xs" type="submit" title="Delete"><?= icon('trash', 'icon-sm') ?></button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="card-body muted">No customers match your search.</div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
