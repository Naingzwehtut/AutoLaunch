<?php
require __DIR__ . '/includes/bootstrap.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM customer WHERE customer_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
if (!$customer) {
    flash('error', 'That customer no longer exists.');
    redirect('admin/users.php');
}
$isMe = $id === current_user_id();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('admin/update-user.php?id=' . $id);
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    // You can't remove your own admin access by accident.
    $role = $isMe ? 'admin' : (($_POST['role'] ?? '') === 'admin' ? 'admin' : 'normal');
    if (mb_strlen($name) < 2) $errors['name'] = 'Enter a name.';

    if (!$errors) {
        $stmt = $conn->prepare("UPDATE customer SET customer_fname = ?, customer_phone = ?, customer_address = ?, customer_role = ? WHERE customer_id = ?");
        $stmt->bind_param('ssssi', $name, $phone, $address, $role, $id);
        $stmt->execute();
        flash('success', $name . "'s account was updated.");
        redirect('admin/users.php');
    }
    $customer = array_merge($customer, ['customer_fname' => $name, 'customer_phone' => $phone, 'customer_address' => $address, 'customer_role' => $role]);
}

$adminTitle = 'Edit customer';
$adminNav = 'customers';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div>
    <nav class="breadcrumbs" style="margin-bottom:6px"><a href="<?= url('admin/users.php') ?>">Customers</a><?= icon('chevron-right', 'icon-sm') ?><span><?= e($customer['customer_fname']) ?></span></nav>
    <h1>Edit customer</h1><p><?= e($customer['customer_email']) ?></p>
  </div>
</div>

<form class="card" method="post" action="<?= url('admin/update-user.php?id=' . $id) ?>" style="max-width:760px" novalidate>
  <div class="card-body">
    <?= csrf_field() ?>
    <div class="form-grid">
      <div class="field"><label for="name">Name</label><input class="input" id="name" name="name" value="<?= e($customer['customer_fname']) ?>" required><?php if (isset($errors['name'])): ?><span class="hint" style="color:var(--danger)"><?= e($errors['name']) ?></span><?php endif; ?></div>
      <div class="field"><label for="phone">Phone</label><input class="input" id="phone" name="phone" value="<?= e($customer['customer_phone']) ?>"></div>
      <div class="field span-2"><label for="address">Address</label><input class="input" id="address" name="address" value="<?= e($customer['customer_address']) ?>"></div>
      <div class="field"><label for="role">Role</label>
        <select class="select" id="role" name="role" <?= $isMe ? 'disabled' : '' ?>>
          <option value="normal" <?= $customer['customer_role'] !== 'admin' ? 'selected' : '' ?>>Customer</option>
          <option value="admin" <?= $customer['customer_role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <span class="hint"><?= $isMe ? 'You cannot change your own role.' : 'Admins can sign in to this panel.' ?></span>
      </div>
    </div>
    <div class="form-actions">
      <a class="btn btn-outline" href="<?= url('admin/users.php') ?>">Cancel</a>
      <button class="btn btn-primary" type="submit" name="update"><?= icon('check', 'icon-sm') ?>Save changes</button>
    </div>
  </div>
</form>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
