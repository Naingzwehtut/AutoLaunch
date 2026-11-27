<?php
require __DIR__ . '/includes/bootstrap.php';

require_login('profile.php');
$user = current_user();
if (!$user) {
    redirect('logout.php');
}
$userId = (int) $user['customer_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('profile.php');
    $action = $_POST['action'] ?? '';

    if ($action === 'details') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        if (mb_strlen($name) < 2) $errors['name'] = 'Enter your name.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
        if (!$errors) {
            $check = $conn->prepare("SELECT 1 FROM customer WHERE customer_email = ? AND customer_id <> ?");
            $check->bind_param('si', $email, $userId);
            $check->execute();
            if ($check->get_result()->fetch_row()) $errors['email'] = 'Another account already uses this email.';
        }
        if (!$errors) {
            $stmt = $conn->prepare("UPDATE customer SET customer_fname = ?, customer_email = ?, customer_phone = ?, customer_address = ? WHERE customer_id = ?");
            $stmt->bind_param('ssssi', $name, $email, $phone, $address, $userId);
            $stmt->execute();
            $_SESSION['customer_name'] = $name;
            $_SESSION['customer_email'] = $email;
            flash('success', 'Your details were saved.');
            redirect('profile.php');
        }
    }

    if ($action === 'password') {
        $stmt = $conn->prepare("SELECT customer_pwd FROM customer WHERE customer_id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stored = $stmt->get_result()->fetch_row()[0];
        $new = (string) ($_POST['new_password'] ?? '');
        if (!verify_customer_password($conn, $userId, (string) ($_POST['current_password'] ?? ''), $stored)) {
            $errors['current_password'] = 'Your current password is not correct.';
        } elseif (strlen($new) < 8) {
            $errors['new_password'] = 'Use at least 8 characters.';
        } elseif ($new !== ($_POST['confirm_password'] ?? '')) {
            $errors['confirm_password'] = 'The passwords do not match.';
        } else {
            store_customer_password($conn, $userId, $new);
            flash('success', 'Your password was changed.');
            redirect('profile.php#password');
        }
    }
}

$orders = $conn->prepare("SELECT order_id, product_name, product_price, quantity, total_price, order_date FROM orders WHERE user_id = ? ORDER BY order_date DESC, order_id DESC");
$orders->bind_param('i', $userId);
$orders->execute();
$orders = $orders->get_result()->fetch_all(MYSQLI_ASSOC);
$orderTotal = array_sum(array_column($orders, 'total_price'));

function err(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<span class="hint" style="color:var(--danger)">' . e($errors[$key]) . '</span>' : '';
}

$pageTitle = 'My account';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?><span>My account</span></nav>
    <h1>Hello, <?= e(strtok($user['customer_fname'], ' ')) ?></h1>
    <p>Manage your details and see your reservations.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container account">
    <aside class="card">
      <div class="account-user">
        <span class="avatar"><?= e(mb_strtoupper(mb_substr($user['customer_fname'], 0, 1))) ?></span>
        <div><strong><?= e($user['customer_fname']) ?></strong><span><?= e($user['customer_email']) ?></span></div>
      </div>
      <nav class="account-nav">
        <a href="#orders" class="is-active"><?= icon('receipt') ?>My orders</a>
        <a href="#details"><?= icon('user') ?>Profile details</a>
        <a href="#password"><?= icon('lock') ?>Password</a>
        <?php if (is_admin()): ?><a href="<?= url('admin/index.php') ?>"><?= icon('dashboard') ?>Admin panel</a><?php endif; ?>
        <a href="<?= url('logout.php') ?>"><?= icon('logout') ?>Sign out</a>
      </nav>
    </aside>

    <div class="stack">
      <div class="card" id="orders">
        <div class="card-head">
          <h2>My orders</h2>
          <?php if ($orders): ?><span class="muted small"><?= count($orders) ?> <?= count($orders) === 1 ? 'item' : 'items' ?> &middot; <?= money($orderTotal) ?></span><?php endif; ?>
        </div>
        <?php if ($orders): ?>
          <div class="table-wrap">
            <table class="table">
              <thead><tr><th>Order</th><th>Car</th><th>Qty</th><th class="text-right">Total</th><th>Date</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach ($orders as $o): ?>
                  <tr>
                    <td class="muted">#<?= (int) $o['order_id'] ?></td>
                    <td class="cell-title"><?= e($o['product_name']) ?></td>
                    <td><?= (int) $o['quantity'] ?></td>
                    <td class="text-right nowrap"><?= money($o['total_price']) ?></td>
                    <td class="nowrap"><?= e(date('j M Y', strtotime($o['order_date']))) ?></td>
                    <td><span class="badge badge-brand"><span class="dot"></span>Reserved</span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="card-body">
            <div class="empty-state" style="border:0;padding:24px">
              <div class="empty-icon"><?= icon('receipt', 'icon-lg') ?></div>
              <h2>No orders yet</h2>
              <p>Cars you reserve will show up here.</p>
              <a class="btn btn-primary" href="<?= url('cars.php') ?>">Browse cars</a>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <form class="card" id="details" method="post" action="<?= url('profile.php') ?>#details" novalidate>
        <div class="card-head"><h2>Profile details</h2></div>
        <div class="card-body">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="details">
          <div class="form-grid">
            <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" value="<?= e($_POST['name'] ?? $user['customer_fname']) ?>" required><?= err($errors, 'name') ?></div>
            <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" value="<?= e($_POST['email'] ?? $user['customer_email']) ?>" required><?= err($errors, 'email') ?></div>
            <div class="field"><label for="phone">Phone</label><input class="input" id="phone" name="phone" type="tel" value="<?= e($_POST['phone'] ?? $user['customer_phone']) ?>"></div>
            <div class="field"><label for="address">Address</label><input class="input" id="address" name="address" value="<?= e($_POST['address'] ?? $user['customer_address']) ?>"></div>
          </div>
          <div class="form-actions"><button class="btn btn-primary" type="submit">Save changes</button></div>
        </div>
      </form>

      <form class="card" id="password" method="post" action="<?= url('profile.php') ?>#password" novalidate>
        <div class="card-head"><h2>Change password</h2></div>
        <div class="card-body">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="password">
          <div class="form-grid">
            <div class="field span-2"><label for="current_password">Current password</label><input class="input" id="current_password" name="current_password" type="password" autocomplete="current-password" required><?= err($errors, 'current_password') ?></div>
            <div class="field"><label for="new_password">New password</label><input class="input" id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="8" required><?= err($errors, 'new_password') ?: '<span class="hint">At least 8 characters</span>' ?></div>
            <div class="field"><label for="confirm_password">Confirm new password</label><input class="input" id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required><?= err($errors, 'confirm_password') ?></div>
          </div>
          <div class="form-actions"><button class="btn btn-dark" type="submit">Update password</button></div>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
