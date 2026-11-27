<?php
require __DIR__ . '/includes/bootstrap.php';

$activeNav = 'home';
$pageDescription = $site['name'] . ': browse inspected new and pre-owned Toyota, Honda, BMW, Mercedes-Benz and Suzuki cars with clear prices.';

$stats = inventory_stats();
$latest = latest_cars(8);
$deals = deal_cars(4);
$brands = brand_summaries();
$heroImage = is_file(__DIR__ . '/admin/upload/bmwx5.jpg') ? url('admin/upload/bmwx5.jpg') : ($latest ? car_image_url($latest[0]['product_img']) : url('images/car-placeholder.svg'));

require __DIR__ . '/includes/layout/header.php';
?>

<section class="hero">
  <div class="container">
    <div>
      <span class="eyebrow"><?= icon('sparkle', 'icon-sm') ?>New and pre-owned cars</span>
      <h1>Find the car that fits <em>your life</em>, not the other way around.</h1>
      <p class="hero-lead">Every car on <?= e($site['name']) ?> is inspected, clearly priced and ready to drive away. Browse online, reserve in minutes, collect from our showroom.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="<?= url('cars.php') ?>">Browse all cars <?= icon('arrow-right') ?></a>
        <a class="btn btn-outline btn-lg" href="<?= url('contact.php') ?>">Book a test drive</a>
      </div>
      <div class="hero-stats">
        <div><strong><?= (int) $stats['cars'] ?>+</strong><span>Cars in stock</span></div>
        <div><strong><?= (int) $stats['brands'] ?></strong><span>Trusted brands</span></div>
        <div><strong><?= $stats['min_price'] ? money($stats['min_price']) : '-' ?></strong><span>Starting price</span></div>
      </div>
    </div>
    <div class="hero-art">
      <img src="<?= $heroImage ?>" alt="A white SUV from our current stock" width="900" height="560">
    </div>
  </div>
</section>

<div class="container finder">
  <form action="<?= url('cars.php') ?>" method="get" aria-label="Find a car">
    <div class="field">
      <label for="f-brand">Make</label>
      <select class="select" id="f-brand" name="brand">
        <option value="">Any make</option>
        <?php foreach (BRANDS as $key => $label): ?><option value="<?= e($key) ?>"><?= e($label) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="f-body">Body type</label>
      <select class="select" id="f-body" name="body">
        <option value="">Any body type</option>
        <?php foreach (BODY_TYPES as $type): ?><option><?= e($type) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="f-fuel">Fuel</label>
      <select class="select" id="f-fuel" name="fuel">
        <option value="">Any fuel</option>
        <?php foreach (FUEL_TYPES as $type): ?><option><?= e($type) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="f-max">Max price</label>
      <select class="select" id="f-max" name="max_price">
        <option value="">No limit</option>
        <?php foreach ([15000, 20000, 30000, 40000, 50000, 75000, 100000] as $p): ?><option value="<?= $p ?>"><?= money($p) ?></option><?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary btn-lg" type="submit"><?= icon('search') ?>Search</button>
  </form>
</div>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Shop by brand</span>
        <h2 class="mb-0">The makes our customers love</h2>
      </div>
      <a class="btn btn-outline" href="<?= url('cars.php') ?>">View all cars <?= icon('arrow-right', 'icon-sm') ?></a>
    </div>
    <div class="brand-grid">
      <?php foreach ($brands as $key => $brand): ?>
        <a class="brand-tile" href="<?= url('cars.php?brand=' . $key) ?>">
          <span class="brand-tile-media"><img src="<?= car_image_url($brand['image']) ?>" alt="" loading="lazy"></span>
          <strong><?= e($brand['label']) ?></strong>
          <span><?= $brand['count'] ?> <?= $brand['count'] === 1 ? 'car' : 'cars' ?> available</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Just arrived</span>
        <h2 class="mb-0">Latest additions</h2>
      </div>
      <a class="btn btn-ghost" href="<?= url('cars.php?sort=newest') ?>">See more <?= icon('arrow-right', 'icon-sm') ?></a>
    </div>
    <?php if ($latest): ?>
      <div class="car-grid">
        <?php foreach ($latest as $car) { include __DIR__ . '/includes/layout/car-card.php'; } ?>
      </div>
    <?php else: ?>
      <div class="empty-state"><div class="empty-icon"><?= icon('car', 'icon-lg') ?></div><h2>New stock coming soon</h2><p>We are restocking the showroom. Check back shortly or get in touch.</p></div>
    <?php endif; ?>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Browse by body type</span>
        <h2 class="mb-0">What are you looking for?</h2>
      </div>
    </div>
    <div class="chip-row">
      <?php foreach (BODY_TYPES as $type): ?>
        <a class="chip" href="<?= url('cars.php?body=' . urlencode($type)) ?>"><?= icon('car', 'icon-sm') ?><?= e($type) ?></a>
      <?php endforeach; ?>
      <a class="chip" href="<?= url('cars.php?fuel=Electric') ?>"><?= icon('sparkle', 'icon-sm') ?>Electric</a>
      <a class="chip" href="<?= url('cars.php?fuel=Hybrid') ?>"><?= icon('fuel', 'icon-sm') ?>Hybrid</a>
    </div>
  </div>
</section>

<?php if ($deals): ?>
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Price drops</span>
        <h2 class="mb-0">This month's best deals</h2>
      </div>
    </div>
    <div class="car-grid">
      <?php foreach ($deals as $car) { include __DIR__ . '/includes/layout/car-card.php'; } ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Why <?= e($site['name']) ?></span>
        <h2 class="mb-0">Buying a car should feel this easy</h2>
      </div>
    </div>
    <div class="features">
      <div class="feature"><div class="feature-icon"><?= icon('shield') ?></div><h3>Inspected and certified</h3><p>Every used car passes a detailed multi-point inspection before it is listed.</p></div>
      <div class="feature"><div class="feature-icon"><?= icon('tag') ?></div><h3>Clear, honest prices</h3><p>The price you see is the price you pay. No hidden fees at the showroom.</p></div>
      <div class="feature"><div class="feature-icon"><?= icon('key') ?></div><h3>Reserve online</h3><p>Hold your car with an online order and collect it at a time that suits you.</p></div>
      <div class="feature"><div class="feature-icon"><?= icon('chat') ?></div><h3>Real people to help</h3><p>Questions about a car or financing? Our team replies within one working day.</p></div>
    </div>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Ready for a test drive?</h2>
        <p>Tell us which car you like and when suits you. We will have it washed, charged and waiting.</p>
      </div>
      <a class="btn btn-primary btn-lg" href="<?= url('contact.php') ?>">Book a test drive <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
