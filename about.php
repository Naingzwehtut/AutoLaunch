<?php
require __DIR__ . '/includes/bootstrap.php';

$stats = inventory_stats();
$image = is_file(__DIR__ . '/admin/upload/5-series-sedan-silver.png') ? url('admin/upload/5-series-sedan-silver.png') : url('images/car-placeholder.svg');

$activeNav = 'about';
$pageTitle = 'About us';
$pageDescription = 'Learn about ' . $site['name'] . ', a car dealership focused on inspected cars, honest prices and friendly service.';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?><span>About</span></nav>
    <h1>About <?= e($site['name']) ?></h1>
    <p>A car dealership built around one idea: buying a car should be simple and honest.</p>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div class="prose">
      <span class="eyebrow">Our story</span>
      <h2>Good cars, clear prices, no pressure.</h2>
      <p><?= e($site['name']) ?> brings together new and carefully selected pre-owned cars from Toyota, Honda, BMW, Mercedes-Benz and Suzuki. Every car is inspected before it is listed, and every price is shown upfront.</p>
      <p>You can browse and reserve online at any time, then visit our showroom to see the car, take a test drive and complete the paperwork with a member of our team. If anything is not right, you can cancel before collection.</p>
      <div class="stat-row">
        <div><strong><?= (int) $stats['cars'] ?>+</strong><span>Cars in stock</span></div>
        <div><strong><?= (int) $stats['brands'] ?></strong><span>Brands</span></div>
        <div><strong>6 days</strong><span>Open every week</span></div>
      </div>
    </div>
    <div class="split-media"><img src="<?= $image ?>" alt="A BMW 5 Series from our showroom"></div>
  </div>
</section>

<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head"><div><span class="eyebrow">What we stand for</span><h2 class="mb-0">Our promise to every customer</h2></div></div>
    <div class="features">
      <div class="feature"><div class="feature-icon"><?= icon('shield') ?></div><h3>Inspected</h3><p>Used cars pass a multi-point inspection covering safety, mechanics and bodywork.</p></div>
      <div class="feature"><div class="feature-icon"><?= icon('tag') ?></div><h3>Transparent</h3><p>One clear price per car. Registration and handover are included.</p></div>
      <div class="feature"><div class="feature-icon"><?= icon('users') ?></div><h3>Helpful</h3><p>Our team gives straight answers and never pushes you into a decision.</p></div>
      <div class="feature"><div class="feature-icon"><?= icon('key') ?></div><h3>Flexible</h3><p>Reserve online, test drive when it suits you, cancel free before collection.</p></div>
    </div>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <div class="cta-band">
      <div><h2>Come and see us</h2><p><?= e($site['address']) ?> &middot; <?= e($site['hours']) ?></p></div>
      <a class="btn btn-primary btn-lg" href="<?= url('contact.php') ?>">Get in touch <?= icon('arrow-right') ?></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
