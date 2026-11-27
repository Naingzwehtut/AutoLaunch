<?php
require __DIR__ . '/../includes/bootstrap.php';

if (is_admin()) {
    redirect('admin/index.php');
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('admin/login.php');
    $email = trim((string) ($_POST['userEmail'] ?? ''));
    $stmt = $conn->prepare("SELECT * FROM customer WHERE customer_email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && $row['customer_role'] === 'admin'
        && verify_customer_password($conn, (int) $row['customer_id'], (string) ($_POST['password'] ?? ''), $row['customer_pwd'])) {
        sign_in($row);
        redirect('admin/index.php');
    }
    $error = 'That email and password do not match an admin account.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Admin sign in | <?= e($site['name']) ?></title>
  <link rel="icon" type="image/png" href="<?= url('images/favicon.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/app.css') ?>">
  <link rel="stylesheet" href="<?= url('css/admin.css') ?>">
</head>
<body>
<main class="admin-login">
  <div class="card">
    <div class="card-body stack">
      <a class="logo" href="<?= url('index.php') ?>"><img src="<?= logo_url() ?>" alt=""><?= e($site['name']) ?></a>
      <div style="text-align:center">
        <h1 style="font-size:1.5rem;margin-bottom:4px">Admin sign in</h1>
        <p class="muted mb-0">Manage cars, orders and customers.</p>
      </div>
      <?php foreach (take_flashes() as $f): ?><div class="alert alert-info"><?= icon('info') ?><div><?= e($f['message']) ?></div></div><?php endforeach; ?>
      <?php if ($error): ?><div class="alert alert-error"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>
      <form method="post" action="<?= url('admin/login.php') ?>" class="stack">
        <?= csrf_field() ?>
        <div class="field"><label for="userEmail">Email</label><input class="input" id="userEmail" name="userEmail" type="email" autocomplete="username" required autofocus value="<?= e($email) ?>"></div>
        <div class="field"><label for="password">Password</label><input class="input" id="password" name="password" type="password" autocomplete="current-password" required></div>
        <button class="btn btn-primary btn-lg btn-block" type="submit" name="login"><?= icon('lock') ?>Sign in</button>
      </form>
      <p class="small muted" style="text-align:center;margin:0"><a href="<?= url('index.php') ?>"><?= icon('arrow-left', 'icon-sm') ?> Back to the store</a></p>
    </div>
  </div>
</main>
</body>
</html>
