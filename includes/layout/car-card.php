<?php
// One car in a grid. Expects $car (a products row).
$was = car_was_price($car);
$isNew = (int) ($car['mileage'] ?? 0) === 0 && $car['mileage'] !== null;
?>
<article class="car-card">
  <a class="car-card-media" href="<?= car_url($car) ?>" tabindex="-1" aria-hidden="true">
    <img src="<?= car_image_url($car['product_img']) ?>" alt="" loading="lazy">
    <span class="car-card-badges">
      <?php if ($isNew): ?><span class="badge badge-dark">New</span><?php endif; ?>
      <?php if ($was): ?><span class="badge badge-danger">Save <?= money($was - $car['product_price']) ?></span><?php endif; ?>
      <?php if ((int) $car['product_left'] <= 0): ?><span class="badge">Sold out</span><?php endif; ?>
    </span>
  </a>
  <div class="car-card-body">
    <span class="car-card-brand"><?= e($car['brand_name'] ?: brand_label($car['product_catag'])) ?></span>
    <h3 class="car-card-title"><a href="<?= car_url($car) ?>"><?= e($car['product_title']) ?></a></h3>
    <div class="car-specs">
      <?php if (!empty($car['year'])): ?><span><?= icon('calendar', 'icon-sm') ?><?= (int) $car['year'] ?></span><?php endif; ?>
      <?php if ((int) ($car['mileage'] ?? 0) > 0): ?><span><?= icon('gauge', 'icon-sm') ?><?= number_format((int) $car['mileage']) ?> km</span><?php endif; ?>
      <?php if (!empty($car['fuel_type'])): ?><span><?= icon('fuel', 'icon-sm') ?><?= e($car['fuel_type']) ?></span><?php endif; ?>
      <?php if (!empty($car['transmission'])): ?><span><?= icon('gear', 'icon-sm') ?><?= e($car['transmission']) ?></span><?php endif; ?>
    </div>
  </div>
  <div class="car-card-foot">
    <div>
      <span class="price"><?= money($car['product_price']) ?></span>
      <?php if ($was): ?><span class="price-was"><?= money($was) ?></span><?php endif; ?>
    </div>
    <span class="car-card-link">View <?= icon('arrow-right', 'icon-sm') ?></span>
  </div>
</article>
