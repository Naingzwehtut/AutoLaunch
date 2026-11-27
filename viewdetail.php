<?php
require __DIR__ . '/includes/bootstrap.php';

$car = find_car((int) ($_GET['id'] ?? 0));

if (!$car) {
    http_response_code(404);
    $pageTitle = 'Car not found';
    require __DIR__ . '/includes/layout/header.php';
    ?>
    <section class="section">
      <div class="container">
        <div class="empty-state">
          <div class="empty-icon"><?= icon('car', 'icon-lg') ?></div>
          <h2>This car is no longer listed</h2>
          <p>It may have just been sold. Have a look at the rest of our stock.</p>
          <a class="btn btn-primary" href="<?= url('cars.php') ?>">Browse cars</a>
        </div>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/layout/footer.php';
    exit;
}

$was = car_was_price($car);
$stock = (int) $car['product_left'];
$images = array_values(array_unique(array_filter([$car['product_img'], $car['image_1'] ?? null, $car['image_2'] ?? null])));
$brand = $car['brand_name'] ?: brand_label($car['product_catag']);
$similar = similar_cars($car, 4);
$inCart = cart_raw()[(int) $car['product_id']] ?? 0;

$specs = array_filter([
    ['calendar', 'Year', $car['year'] ?? null],
    ['gauge', 'Mileage', (int) ($car['mileage'] ?? 0) > 0 ? number_format((int) $car['mileage']) . ' km' : ($car['mileage'] !== null ? 'Brand new' : null)],
    ['fuel', 'Fuel', $car['fuel_type'] ?? null],
    ['gear', 'Gearbox', $car['transmission'] ?? null],
    ['car', 'Body', $car['body_type'] ?? null],
    ['palette', 'Colour', $car['color'] ?? null],
], fn($s) => $s[2] !== null && $s[2] !== '');

$activeNav = 'cars';
$pageTitle = $car['product_title'];
$pageDescription = $car['product_title'] . ' for ' . money($car['product_price']) . '. ' . mb_substr(strip_tags($car['product_desc']), 0, 140);
require __DIR__ . '/includes/layout/header.php';
?>

<section class="section-sm">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?>
      <a href="<?= url('cars.php') ?>">Cars</a><?= icon('chevron-right', 'icon-sm') ?>
      <a href="<?= url('cars.php?brand=' . urlencode($car['product_catag'])) ?>"><?= e(brand_label($car['product_catag'])) ?></a><?= icon('chevron-right', 'icon-sm') ?>
      <span><?= e($car['product_title']) ?></span>
    </nav>

    <div class="detail">
      <div class="detail-gallery">
        <div data-gallery>
          <div class="gallery-main">
            <img data-gallery-main src="<?= car_image_url($images[0] ?? null) ?>" alt="<?= e($car['product_title']) ?>">
          </div>
          <?php if (count($images) > 1): ?>
            <div class="gallery-thumbs">
              <?php foreach ($images as $i => $img): ?>
                <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-gallery-thumb="<?= car_image_url($img) ?>" aria-label="Show photo <?= $i + 1 ?>"><img src="<?= car_image_url($img) ?>" alt=""></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="detail-info">
        <div class="detail-section card" style="margin-top:0">
          <div class="card-body">
            <h2>About this car</h2>
            <p><?= nl2br(e($car['product_desc'])) ?></p>
          </div>
        </div>

        <div class="detail-section card">
          <div class="card-body">
            <h2>Specifications</h2>
            <table class="spec-table">
              <tr><th>Make</th><td><?= e($brand) ?></td></tr>
              <?php if (!empty($car['model'])): ?><tr><th>Model</th><td><?= e($car['model']) ?></td></tr><?php endif; ?>
              <?php foreach ($specs as [$icon, $label, $value]): ?><tr><th><?= e($label) ?></th><td><?= e($value) ?></td></tr><?php endforeach; ?>
              <tr><th>Stock number</th><td>AL-<?= str_pad((string) $car['product_id'], 5, '0', STR_PAD_LEFT) ?></td></tr>
            </table>
          </div>
        </div>
      </div>

      <aside class="detail-panel">
        <div class="card">
          <div class="card-body">
            <div>
              <span class="car-card-brand"><?= e($brand) ?><?= !empty($car['model']) ? ' &middot; ' . e($car['model']) : '' ?></span>
              <h1 class="detail-title"><?= e($car['product_title']) ?></h1>
            </div>
            <div>
              <div class="detail-price">
                <span class="price"><?= money($car['product_price']) ?></span>
                <?php if ($was): ?><span class="price-was"><?= money($was) ?></span><span class="badge badge-danger">Save <?= money($was - $car['product_price']) ?></span><?php endif; ?>
              </div>
              <?php if ($stock > 3): ?><span class="stock in"><span class="dot"></span>In stock</span>
              <?php elseif ($stock > 0): ?><span class="stock low"><span class="dot"></span>Only <?= $stock ?> left</span>
              <?php else: ?><span class="stock out"><span class="dot"></span>Sold out</span><?php endif; ?>
            </div>

            <?php if ($specs): ?>
              <div class="spec-grid">
                <?php foreach (array_slice($specs, 0, 6) as [$icon, $label, $value]): ?>
                  <div class="spec"><span class="label-sm"><?= icon($icon, 'icon-sm') ?><?= e($label) ?></span><strong><?= e($value) ?></strong></div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if ($stock > 0): ?>
              <form action="<?= url('manage_cart.php') ?>" method="post" class="stack">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int) $car['product_id'] ?>">
                <div class="buy-row">
                  <div class="qty" data-qty>
                    <button type="button" data-step="-1" aria-label="One fewer"><?= icon('minus', 'icon-sm') ?></button>
                    <input type="number" name="qty" value="1" min="1" max="<?= min(10, $stock) ?>" aria-label="Quantity">
                    <button type="button" data-step="1" aria-label="One more"><?= icon('plus', 'icon-sm') ?></button>
                  </div>
                  <button class="btn btn-primary" type="submit"><?= icon('cart') ?><?= $inCart ? 'Add another' : 'Add to cart' ?></button>
                </div>
              </form>
            <?php endif; ?>
            <a class="btn btn-outline btn-block" href="<?= url('contact.php?car=' . (int) $car['product_id']) ?>"><?= icon('calendar') ?>Book a test drive</a>

            <div class="assurance">
              <div><?= icon('shield') ?>Multi-point inspection passed</div>
              <div><?= icon('check-circle') ?>Free cancellation before collection</div>
              <div><?= icon('phone') ?>Questions? Call <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $site['phone'])) ?>"><?= e($site['phone']) ?></a></div>
            </div>
          </div>
        </div>
      </aside>
    </div>

    <?php if ($similar): ?>
      <div class="section" style="padding-bottom:0">
        <div class="section-head">
          <div><span class="eyebrow">You may also like</span><h2 class="mb-0">Similar cars</h2></div>
          <a class="btn btn-ghost" href="<?= url('cars.php?brand=' . urlencode($car['product_catag'])) ?>">More <?= e(brand_label($car['product_catag'])) ?> <?= icon('arrow-right', 'icon-sm') ?></a>
        </div>
        <div class="car-grid">
          <?php foreach ($similar as $car) { include __DIR__ . '/includes/layout/car-card.php'; } ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
