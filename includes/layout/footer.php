</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="logo" href="<?= url('index.php') ?>"><img src="<?= logo_url() ?>" alt=""><?= e($site['name']) ?></a>
        <p><?= e($site['tagline']) ?></p>
      </div>
      <div>
        <h3>Shop</h3>
        <ul class="footer-links">
          <li><a href="<?= url('cars.php') ?>">All cars</a></li>
          <?php foreach (BRANDS as $key => $label): ?>
            <li><a href="<?= url('cars.php?brand=' . $key) ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h3>Company</h3>
        <ul class="footer-links">
          <li><a href="<?= url('about.php') ?>">About us</a></li>
          <li><a href="<?= url('contact.php') ?>">Contact</a></li>
          <li><a href="<?= url('profile.php') ?>">My account</a></li>
          <li><a href="<?= url('cart.php') ?>">Cart</a></li>
        </ul>
      </div>
      <div>
        <h3>Visit us</h3>
        <ul class="footer-links footer-contact">
          <li><?= icon('pin', 'icon-sm') ?><span><?= e($site['address']) ?></span></li>
          <li><?= icon('phone', 'icon-sm') ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $site['phone'])) ?>"><?= e($site['phone']) ?></a></li>
          <li><?= icon('mail', 'icon-sm') ?><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
          <li><?= icon('clock', 'icon-sm') ?><span><?= e($site['hours']) ?></span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= e($site['name']) ?>. All rights reserved.</span>
      <span>Prices include VAT. Images are for illustration.</span>
    </div>
  </div>
</footer>

<script src="<?= url('js/app.js') ?>?v=<?= filemtime(__DIR__ . '/../../js/app.js') ?>" defer></script>
</body>
</html>
