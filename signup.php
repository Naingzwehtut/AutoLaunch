<?php
require __DIR__ . '/includes/bootstrap.php';

$next = safe_next($_GET['next'] ?? $_POST['next'] ?? null);
if (current_user_id()) {
    redirect($next);
}

$errors = [];
$form = ['name' => '', 'email' => '', 'number' => '', 'address' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('signup.php');
    foreach ($form as $key => $_) {
        $form[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $pwd = (string) ($_POST['pwd'] ?? '');
    $rpwd = (string) ($_POST['rpwd'] ?? '');

    if (mb_strlen($form['name']) < 2) $errors['name'] = 'Enter your name.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if (strlen(preg_replace('/[^0-9]/', '', $form['number'])) < 7) $errors['number'] = 'Enter a valid phone number.';
    if (mb_strlen($form['address']) < 5) $errors['address'] = 'Enter your address.';
    if (strlen($pwd) < 8) $errors['pwd'] = 'Use at least 8 characters.';
    if ($pwd !== $rpwd) $errors['rpwd'] = 'The passwords do not match.';

    if (!$errors) {
        $check = $conn->prepare("SELECT 1 FROM customer WHERE customer_email = ?");
        $check->bind_param('s', $form['email']);
        $check->execute();
        if ($check->get_result()->fetch_row()) {
            $errors['email'] = 'An account with this email already exists. Try signing in.';
        }
    }

    if (!$errors) {
        $hash = hash_customer_password($pwd);
        $stmt = $conn->prepare("INSERT INTO customer (customer_fname, customer_email, customer_pwd, customer_phone, customer_address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $form['name'], $form['email'], $hash, $form['number'], $form['address']);
        $stmt->execute();
        sign_in([
            'customer_id' => $conn->insert_id,
            'customer_role' => 'normal',
            'customer_fname' => $form['name'],
            'customer_email' => $form['email'],
        ]);
        flash('success', 'Your account is ready. Welcome to ' . $site['name'] . '!');
        redirect($next);
    }
}

function field_error(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<span class="hint" style="color:var(--danger)">' . e($errors[$key]) . '</span>' : '';
}

$pageTitle = 'Create an account';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="auth">
  <div class="auth-aside">
    <span class="eyebrow" style="color:#8fb0ff">Join <?= e($site['name']) ?></span>
    <h2>Reserve your next car in minutes.</h2>
    <ul>
      <li><?= icon('check-circle') ?>Free account, no obligation</li>
      <li><?= icon('check-circle') ?>Reserve online, pay at collection</li>
      <li><?= icon('check-circle') ?>All your orders in one place</li>
    </ul>
  </div>
  <div class="auth-main">
    <div class="auth-card">
      <h1>Create your account</h1>
      <p>It takes less than a minute.</p>
      <form method="post" action="<?= url('signup.php') ?>" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <div class="field">
          <label for="name">Full name</label>
          <input class="input" id="name" name="name" autocomplete="name" required value="<?= e($form['name']) ?>">
          <?= field_error($errors, 'name') ?>
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input class="input" id="email" name="email" type="email" autocomplete="email" required value="<?= e($form['email']) ?>">
          <?= field_error($errors, 'email') ?>
        </div>
        <div class="form-grid">
          <div class="field">
            <label for="number">Phone</label>
            <input class="input" id="number" name="number" type="tel" autocomplete="tel" required value="<?= e($form['number']) ?>">
            <?= field_error($errors, 'number') ?>
          </div>
          <div class="field">
            <label for="address">City / address</label>
            <input class="input" id="address" name="address" autocomplete="street-address" required value="<?= e($form['address']) ?>">
            <?= field_error($errors, 'address') ?>
          </div>
          <div class="field">
            <label for="pwd">Password</label>
            <input class="input" id="pwd" name="pwd" type="password" autocomplete="new-password" minlength="8" required>
            <?= field_error($errors, 'pwd') ?: '<span class="hint">At least 8 characters</span>' ?>
          </div>
          <div class="field">
            <label for="rpwd">Confirm password</label>
            <input class="input" id="rpwd" name="rpwd" type="password" autocomplete="new-password" required>
            <?= field_error($errors, 'rpwd') ?>
          </div>
        </div>
        <button class="btn btn-primary btn-lg btn-block" type="submit" name="submit">Create account</button>
      </form>
      <p class="auth-switch">Already have an account? <a href="<?= url('login.php') ?>">Sign in</a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
