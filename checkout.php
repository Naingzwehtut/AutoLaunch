<?php
require __DIR__ . '/includes/bootstrap.php';

require_login('checkout.php');
$user = current_user();
$items = cart_items();
if (!$items) {
    flash('info', 'Your cart is empty.');
    redirect('cart.php');
}
$total = cart_total($items);
$errors = [];
$form = [
    'phone' => $user['customer_phone'],
    'address' => $user['customer_address'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('checkout.php');
    $form['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $form['address'] = trim((string) ($_POST['address'] ?? ''));

    if (strlen(preg_replace('/[^0-9]/', '', $form['phone'])) < 7) {
        $errors['phone'] = 'Enter a phone number we can reach you on.';
    }
    if (mb_strlen($form['address']) < 5) {
        $errors['address'] = 'Enter your address.';
    }
    if (empty($_POST['agree'])) {
        $errors['agree'] = 'Please confirm the reservation terms.';
    }

    if (!$errors) {
        $conn->begin_transaction();
        try {
            $userId = (int) $user['customer_id'];
            $update = $conn->prepare("UPDATE customer SET customer_phone = ?, customer_address = ? WHERE customer_id = ?");
            $update->bind_param('ssi', $form['phone'], $form['address'], $userId);
            $update->execute();

            $stock = $conn->prepare("UPDATE products SET product_left = product_left - ? WHERE product_id = ? AND product_left >= ?");
            $insert = $conn->prepare("INSERT INTO orders (product_name, product_price, quantity, total_price, user_id) VALUES (?, ?, ?, ?, ?)");
            foreach ($items as $item) {
                $car = $item['car'];
                $id = (int) $car['product_id'];
                $qty = $item['qty'];
                $stock->bind_param('iii', $qty, $id, $qty);
                $stock->execute();
                if ($stock->affected_rows !== 1) {
                    throw new RuntimeException($car['product_title'] . ' just sold out.');
                }
                $price = (float) $car['product_price'];
                $lineTotal = $price * $qty;
                $name = $car['product_title'];
                $insert->bind_param('sdidi', $name, $price, $qty, $lineTotal, $userId);
                $insert->execute();
            }
            $conn->commit();
            unset($_SESSION['cart']);
            flash('success', 'Thank you! Your reservation is confirmed. We will call you within one working day to arrange collection.');
            redirect('profile.php#orders');
        } catch (RuntimeException $e) {
            $conn->rollback();
            $errors['form'] = $e->getMessage() . ' Please review your cart.';
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            error_log('Checkout failed: ' . $e->getMessage());
            $errors['form'] = 'We could not place your order. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?><a href="<?= url('cart.php') ?>">Cart</a><?= icon('chevron-right', 'icon-sm') ?><span>Checkout</span></nav>
    <h1>Checkout</h1>
    <p>Confirm your details to reserve. You pay at the showroom when you collect.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <?php if (!empty($errors['form'])): ?>
      <div class="alert alert-error" style="margin-bottom:20px"><?= icon('alert') ?><div><?= e($errors['form']) ?></div></div>
    <?php endif; ?>
    <form class="two-col" method="post" action="<?= url('checkout.php') ?>" novalidate>
      <?= csrf_field() ?>
      <div class="stack">
        <div class="card">
          <div class="card-head"><h2>1. Your details</h2></div>
          <div class="card-body">
            <div class="form-grid">
              <div class="field">
                <label>Name</label>
                <input class="input" value="<?= e($user['customer_fname']) ?>" disabled>
              </div>
              <div class="field">
                <label>Email</label>
                <input class="input" value="<?= e($user['customer_email']) ?>" disabled>
              </div>
              <div class="field span-2">
                <label for="phone">Phone</label>
                <input class="input" id="phone" name="phone" type="tel" autocomplete="tel" value="<?= e($form['phone']) ?>" required>
                <?php if (!empty($errors['phone'])): ?><span class="hint" style="color:var(--danger)"><?= e($errors['phone']) ?></span><?php endif; ?>
              </div>
              <div class="field span-2">
                <label for="address">Address</label>
                <textarea class="textarea" id="address" name="address" rows="3" autocomplete="street-address" required><?= e($form['address']) ?></textarea>
                <?php if (!empty($errors['address'])): ?><span class="hint" style="color:var(--danger)"><?= e($errors['address']) ?></span><?php endif; ?>
              </div>
            </div>
            <p class="small muted" style="margin:12px 0 0">Not you? <a href="<?= url('logout.php') ?>">Sign out</a></p>
          </div>
        </div>

        <div class="card">
          <div class="card-head"><h2>2. Collection and payment</h2></div>
          <div class="card-body stack">
            <div class="contact-item">
              <div class="feature-icon"><?= icon('pin') ?></div>
              <div><strong>Collect from our showroom</strong><span><?= e($site['address']) ?> &middot; <?= e($site['hours']) ?></span></div>
            </div>
            <div class="contact-item">
              <div class="feature-icon"><?= icon('receipt') ?></div>
              <div><strong>Pay on collection</strong><span>Bank transfer, card or finance. No payment is taken online.</span></div>
            </div>
            <label class="check"><input type="checkbox" name="agree" value="1" <?= !empty($_POST['agree']) ? 'checked' : '' ?>>I understand this reserves the car and payment is due at collection.</label>
            <?php if (!empty($errors['agree'])): ?><span class="hint" style="color:var(--danger)"><?= e($errors['agree']) ?></span><?php endif; ?>
          </div>
        </div>
      </div>

      <aside class="summary card">
        <div class="card-body">
          <h2 style="font-size:1.15rem">Your order</h2>
          <?php foreach ($items as $item): $car = $item['car']; ?>
            <div class="summary-row" style="gap:12px">
              <span><?= e($car['product_title']) ?><?= $item['qty'] > 1 ? ' &times; ' . $item['qty'] : '' ?></span>
              <span class="nowrap"><?= money($item['line_total']) ?></span>
            </div>
          <?php endforeach; ?>
          <div class="summary-row"><span>Registration and handover</span><span>Free</span></div>
          <div class="summary-row total"><span>Total due at collection</span><span><?= money($total) ?></span></div>
          <button class="btn btn-primary btn-lg btn-block" style="margin-top:18px" type="submit"><?= icon('lock') ?>Reserve now</button>
          <a class="btn btn-ghost btn-block" style="margin-top:8px" href="<?= url('cart.php') ?>">Back to cart</a>
        </div>
      </aside>
    </form>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
