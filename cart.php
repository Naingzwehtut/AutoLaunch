<?php
require __DIR__ . '/includes/bootstrap.php';

$items = cart_items();
$total = cart_total($items);

$pageTitle = 'Your cart';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?><span>Cart</span></nav>
    <h1>Your cart</h1>
    <p><?= $items ? 'Review your cars, then reserve them at checkout.' : 'Your cart is empty.' ?></p>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <?php if (!$items): ?>
      <div class="empty-state">
        <div class="empty-icon"><?= icon('cart', 'icon-lg') ?></div>
        <h2>Nothing here yet</h2>
        <p>When you find a car you like, add it to your cart to reserve it.</p>
        <a class="btn btn-primary" href="<?= url('cars.php') ?>">Browse cars</a>
      </div>
    <?php else: ?>
      <div class="two-col">
        <div class="card">
          <div class="card-head">
            <h2><?= count($items) ?> <?= count($items) === 1 ? 'car' : 'cars' ?></h2>
            <form action="<?= url('manage_cart.php') ?>" method="post" data-confirm="Remove everything from your cart?">
              <?= csrf_field() ?><input type="hidden" name="action" value="clear">
              <button class="btn btn-ghost btn-sm" type="submit">Clear cart</button>
            </form>
          </div>
          <div class="line-items">
            <?php foreach ($items as $item): $car = $item['car']; ?>
              <div class="line-item">
                <a class="line-item-media" href="<?= car_url($car) ?>"><img src="<?= car_image_url($car['product_img']) ?>" alt=""></a>
                <div>
                  <span class="car-card-brand"><?= e($car['brand_name'] ?: brand_label($car['product_catag'])) ?></span>
                  <h3><a href="<?= car_url($car) ?>"><?= e($car['product_title']) ?></a></h3>
                  <div class="car-specs">
                    <?php if (!empty($car['year'])): ?><span><?= icon('calendar', 'icon-sm') ?><?= (int) $car['year'] ?></span><?php endif; ?>
                    <?php if (!empty($car['fuel_type'])): ?><span><?= icon('fuel', 'icon-sm') ?><?= e($car['fuel_type']) ?></span><?php endif; ?>
                    <span><?= money($car['product_price']) ?> each</span>
                  </div>
                  <div class="line-item-controls">
                    <form action="<?= url('manage_cart.php') ?>" method="post" style="display:flex;gap:8px;align-items:center">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="update">
                      <input type="hidden" name="product_id" value="<?= (int) $car['product_id'] ?>">
                      <label class="sr-only" for="qty-<?= (int) $car['product_id'] ?>">Quantity</label>
                      <select class="select" id="qty-<?= (int) $car['product_id'] ?>" name="qty" style="width:84px;height:36px" data-autosubmit>
                        <?php for ($q = 1; $q <= max(1, min(10, (int) $car['product_left'])); $q++): ?><option <?= $q === $item['qty'] ? 'selected' : '' ?>><?= $q ?></option><?php endfor; ?>
                      </select>
                      <noscript><button class="btn btn-outline btn-xs" type="submit">Update</button></noscript>
                    </form>
                    <form action="<?= url('manage_cart.php') ?>" method="post">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="remove">
                      <input type="hidden" name="product_id" value="<?= (int) $car['product_id'] ?>">
                      <button class="btn btn-ghost btn-sm" type="submit"><?= icon('trash', 'icon-sm') ?>Remove</button>
                    </form>
                  </div>
                </div>
                <div class="line-item-total"><strong><?= money($item['line_total']) ?></strong></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <aside class="summary card">
          <div class="card-body">
            <h2 style="font-size:1.15rem">Order summary</h2>
            <div class="summary-row"><span>Subtotal</span><span><?= money($total) ?></span></div>
            <div class="summary-row"><span>Registration and handover</span><span>Free</span></div>
            <div class="summary-row total"><span>Total</span><span><?= money($total) ?></span></div>
            <a class="btn btn-primary btn-lg btn-block" style="margin-top:18px" href="<?= url('checkout.php') ?>">Continue to checkout <?= icon('arrow-right') ?></a>
            <a class="btn btn-ghost btn-block" style="margin-top:8px" href="<?= url('cars.php') ?>">Keep browsing</a>
            <div class="assurance" style="margin-top:18px">
              <div><?= icon('lock') ?>No payment taken online</div>
              <div><?= icon('check-circle') ?>Free cancellation before collection</div>
            </div>
          </div>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
