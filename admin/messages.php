<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('admin/messages.php');
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'read' || $action === 'unread') {
        $flag = $action === 'read' ? 1 : 0;
        $stmt = $conn->prepare("UPDATE contact_messages SET is_read = ? WHERE id = ?");
        $stmt->bind_param('ii', $flag, $id);
        $stmt->execute();
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('success', 'The message was deleted.');
    }
    redirect('admin/messages.php' . ($action !== 'delete' && $action !== 'unread' ? '?open=' . $id : ''));
}

$open = (int) ($_GET['open'] ?? 0);
if ($open) {
    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->bind_param('i', $open);
    $stmt->execute();
}
$messages = $conn->query("SELECT m.*, p.product_title FROM contact_messages m LEFT JOIN products p ON p.product_id = m.product_id ORDER BY m.created_at DESC, m.id DESC")->fetch_all(MYSQLI_ASSOC);
$current = null;
foreach ($messages as $m) {
    if ((int) $m['id'] === $open) $current = $m;
}

$adminTitle = 'Messages';
$adminNav = 'messages';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div><h1>Messages</h1><p>Test drive requests and questions from the contact form.</p></div>
</div>

<?php if ($current): ?>
  <div class="card">
    <div class="card-head">
      <h2><?= e($current['subject']) ?></h2>
      <a class="btn btn-ghost btn-sm" href="<?= url('admin/messages.php') ?>"><?= icon('close', 'icon-sm') ?>Close</a>
    </div>
    <div class="card-body stack">
      <div class="car-specs">
        <span><?= icon('user', 'icon-sm') ?><?= e($current['name']) ?></span>
        <span><?= icon('mail', 'icon-sm') ?><a href="mailto:<?= e($current['email']) ?>?subject=<?= rawurlencode('Re: ' . $current['subject']) ?>"><?= e($current['email']) ?></a></span>
        <?php if ($current['phone']): ?><span><?= icon('phone', 'icon-sm') ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $current['phone'])) ?>"><?= e($current['phone']) ?></a></span><?php endif; ?>
        <span><?= icon('clock', 'icon-sm') ?><?= e(date('j M Y, H:i', strtotime($current['created_at']))) ?></span>
        <?php if ($current['product_title']): ?><span><?= icon('car', 'icon-sm') ?><a href="<?= url('viewdetail.php?id=' . (int) $current['product_id']) ?>" target="_blank" rel="noopener"><?= e($current['product_title']) ?></a></span><?php endif; ?>
      </div>
      <p style="white-space:pre-line;color:var(--ink);margin:0"><?= e($current['message']) ?></p>
      <div class="form-actions" style="justify-content:flex-start">
        <a class="btn btn-primary btn-sm" href="mailto:<?= e($current['email']) ?>?subject=<?= rawurlencode('Re: ' . $current['subject']) ?>"><?= icon('mail', 'icon-sm') ?>Reply by email</a>
        <form method="post" action="<?= url('admin/messages.php') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $current['id'] ?>"><input type="hidden" name="action" value="unread"><button class="btn btn-outline btn-sm" type="submit">Mark unread</button></form>
        <form method="post" action="<?= url('admin/messages.php') ?>" data-confirm="Delete this message?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $current['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-soft-danger btn-sm" type="submit"><?= icon('trash', 'icon-sm') ?>Delete</button></form>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="card">
  <?php if ($messages): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>From</th><th>Topic</th><th>Message</th><th>Received</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($messages as $m): ?>
            <tr class="<?= $m['is_read'] ? '' : 'unread' ?>">
              <td><span class="cell-title"><?= e($m['name']) ?></span><br><span class="muted small"><?= e($m['email']) ?></span></td>
              <td class="nowrap"><?= e($m['subject']) ?></td>
              <td><div class="message-preview"><?= e($m['message']) ?></div></td>
              <td class="nowrap muted"><?= e(date('j M, H:i', strtotime($m['created_at']))) ?></td>
              <td class="text-right"><a class="btn btn-outline btn-xs" href="<?= url('admin/messages.php?open=' . (int) $m['id']) ?>">Open</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="card-body"><div class="empty-state" style="border:0"><div class="empty-icon"><?= icon('inbox', 'icon-lg') ?></div><h2>Inbox zero</h2><p>Messages from the contact form will appear here.</p></div></div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
