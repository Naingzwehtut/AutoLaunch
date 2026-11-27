<?php
require __DIR__ . '/includes/bootstrap.php';

$car = [];
$errors = $_SESSION['car_form_errors'] ?? [];
unset($_SESSION['car_form_errors']);

$adminTitle = 'Add a car';
$adminNav = 'cars';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div>
    <nav class="breadcrumbs" style="margin-bottom:6px"><a href="<?= url('admin/post.php') ?>">Cars</a><?= icon('chevron-right', 'icon-sm') ?><span>Add a car</span></nav>
    <h1>Add a car</h1><p>Fill in the details and upload a photo. It appears on the store straight away.</p>
  </div>
</div>
<?php require __DIR__ . '/includes/car-form.php'; ?>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
