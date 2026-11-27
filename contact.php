<?php
require __DIR__ . '/includes/bootstrap.php';

$car = isset($_GET['car']) || isset($_POST['product_id']) ? find_car((int) ($_POST['product_id'] ?? $_GET['car'])) : null;
$user = current_user();
$errors = [];
$subjects = ['Test drive', 'Question about a car', 'Financing', 'Trade-in valuation', 'Something else'];
$form = [
    'name' => $user['customer_fname'] ?? '',
    'email' => $user['customer_email'] ?? '',
    'phone' => $user['customer_phone'] ?? '',
    'subject' => $car ? 'Test drive' : 'Question about a car',
    'message' => $car ? "I'd like to book a test drive of the " . $car['product_title'] . ". My preferred day and time are: " : '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('contact.php');
    foreach ($form as $key => $_) {
        $form[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if (mb_strlen($form['name']) < 2) $errors['name'] = 'Enter your name.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
    if (!in_array($form['subject'], $subjects, true)) $errors['subject'] = 'Choose a topic.';
    if (mb_strlen($form['message']) < 10) $errors['message'] = 'Tell us a little more (at least 10 characters).';
    // Bots tend to fill every field, including this hidden one.
    if (!empty($_POST['website'])) $errors['form'] = 'Message not sent.';

    if (!$errors) {
        $productId = $car ? (int) $car['product_id'] : null;
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, product_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('sssssi', $form['name'], $form['email'], $form['phone'], $form['subject'], $form['message'], $productId);
        $stmt->execute();
        flash('success', 'Thanks, ' . strtok($form['name'], ' ') . '! We received your message and will reply within one working day.');
        redirect('contact.php');
    }
}

function contact_error(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<span class="hint" style="color:var(--danger)">' . e($errors[$key]) . '</span>' : '';
}

$activeNav = 'contact';
$pageTitle = 'Contact us';
$pageDescription = 'Contact ' . $site['name'] . ' to book a test drive or ask about a car. Call ' . $site['phone'] . '.';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?><span>Contact</span></nav>
    <h1>Contact us</h1>
    <p>Book a test drive, ask about a car or get a trade-in valuation. We reply within one working day.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container two-col">
    <form class="card" method="post" action="<?= url('contact.php') ?>" novalidate>
      <div class="card-head"><h2>Send us a message</h2></div>
      <div class="card-body">
        <?= csrf_field() ?>
        <?php if ($car): ?>
          <input type="hidden" name="product_id" value="<?= (int) $car['product_id'] ?>">
          <div class="contact-item" style="margin-bottom:18px">
            <div class="line-item-media" style="width:110px;flex:none"><img src="<?= car_image_url($car['product_img']) ?>" alt=""></div>
            <div><span class="car-card-brand">About this car</span><strong><?= e($car['product_title']) ?></strong><span><?= money($car['product_price']) ?></span></div>
          </div>
        <?php endif; ?>
        <?php if (!empty($errors['form'])): ?><div class="alert alert-error" style="margin-bottom:16px"><?= icon('alert') ?><div><?= e($errors['form']) ?></div></div><?php endif; ?>
        <div class="form-grid">
          <div class="field"><label for="name">Name</label><input class="input" id="name" name="name" autocomplete="name" required value="<?= e($form['name']) ?>"><?= contact_error($errors, 'name') ?></div>
          <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" autocomplete="email" required value="<?= e($form['email']) ?>"><?= contact_error($errors, 'email') ?></div>
          <div class="field"><label for="phone">Phone <span class="muted">(optional)</span></label><input class="input" id="phone" name="phone" type="tel" autocomplete="tel" value="<?= e($form['phone']) ?>"></div>
          <div class="field"><label for="subject">Topic</label>
            <select class="select" id="subject" name="subject">
              <?php foreach ($subjects as $s): ?><option <?= $form['subject'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
            </select><?= contact_error($errors, 'subject') ?>
          </div>
          <div class="field span-2"><label for="message">Message</label><textarea class="textarea" id="message" name="message" rows="6" required><?= e($form['message']) ?></textarea><?= contact_error($errors, 'message') ?></div>
          <div class="sr-only" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
        </div>
        <div class="form-actions"><button class="btn btn-primary btn-lg" type="submit"><?= icon('mail') ?>Send message</button></div>
      </div>
    </form>

    <aside class="contact-list">
      <div class="contact-item"><div class="feature-icon"><?= icon('phone') ?></div><div><strong>Call us</strong><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $site['phone'])) ?>"><?= e($site['phone']) ?></a></div></div>
      <div class="contact-item"><div class="feature-icon"><?= icon('mail') ?></div><div><strong>Email</strong><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></div></div>
      <div class="contact-item"><div class="feature-icon"><?= icon('pin') ?></div><div><strong>Showroom</strong><span><?= e($site['address']) ?></span></div></div>
      <div class="contact-item"><div class="feature-icon"><?= icon('clock') ?></div><div><strong>Opening hours</strong><span><?= e($site['hours']) ?><br>Sunday closed</span></div></div>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
