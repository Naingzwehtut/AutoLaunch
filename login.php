<?php
require __DIR__ . '/includes/bootstrap.php';

$next = safe_next($_GET['next'] ?? $_POST['next'] ?? null);
if (current_user_id()) {
    redirect($next);
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('login.php');
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['pwd'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM customer WHERE customer_email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row && verify_customer_password($conn, (int) $row['customer_id'], $password, $row['customer_pwd'])) {
        sign_in($row);
        flash('success', 'Welcome back, ' . strtok($row['customer_fname'], ' ') . '.');
        redirect($next);
    }
    $error = 'That email and password do not match an account.';
}

$pageTitle = 'Sign in';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="auth">
  <div class="auth-aside">
    <span class="eyebrow" style="color:#8fb0ff">Your account</span>
    <h2>Pick up where you left off.</h2>
    <ul>
      <li><?= icon('check-circle') ?>Track your reservations</li>
      <li><?= icon('check-circle') ?>Check out faster with saved details</li>
      <li><?= icon('check-circle') ?>Hear first about price drops</li>
    </ul>
  </div>
  <div class="auth-main">
    <div class="auth-card">
      <h1>Sign in</h1>
      <p>Welcome back to <?= e($site['name']) ?>.</p>
      <?php if ($error): ?><div class="alert alert-error" style="margin-bottom:16px"><?= icon('alert') ?><div><?= e($error) ?></div></div><?php endif; ?>
      <form method="post" action="<?= url('login.php') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="field">
          <label for="email">Email</label>
          <input class="input" id="email" name="email" type="email" autocomplete="email" required autofocus value="<?= e($email) ?>">
        </div>
        <div class="field">
          <label for="pwd">Password</label>
          <input class="input" id="pwd" name="pwd" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary btn-lg btn-block" type="submit" name="login">Sign in</button>
      </form>
      <p class="auth-switch">New to <?= e($site['name']) ?>? <a href="<?= url('signup.php' . ($next !== 'profile.php' ? '?next=' . rawurlencode($next) : '')) ?>">Create an account</a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
