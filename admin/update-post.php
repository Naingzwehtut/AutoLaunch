<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
if (!$car) {
    flash('error', 'That car no longer exists.');
    redirect('admin/post.php');
}
$errors = $_SESSION['car_form_errors'] ?? [];
unset($_SESSION['car_form_errors']);

$adminTitle = 'Edit car';
$adminNav = 'cars';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div>
    <nav class="breadcrumbs" style="margin-bottom:6px"><a href="<?= url('admin/post.php') ?>">Cars</a><?= icon('chevron-right', 'icon-sm') ?><span><?= e($car['product_title']) ?></span></nav>
    <h1>Edit car</h1><p>AL-<?= str_pad((string) $car['product_id'], 5, '0', STR_PAD_LEFT) ?> &middot; added <?= e(date('j M Y', strtotime($car['created_at']))) ?></p>
  </div>
  <div class="actions"><a class="btn btn-outline" href="<?= car_url($car) ?>" target="_blank" rel="noopener"><?= icon('eye', 'icon-sm') ?>View on store</a></div>
</div>
<?php require __DIR__ . '/includes/car-form.php'; ?>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
