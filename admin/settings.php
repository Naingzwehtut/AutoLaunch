<?php
require __DIR__ . '/includes/bootstrap.php';

$settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc() ?: ['website_name' => $site['name'], 'website_logo' => '', 'website_footer' => $site['tagline']];

$adminTitle = 'Settings';
$adminNav = 'settings';
require __DIR__ . '/includes/layout-header.php';
?>
<div class="admin-page-head">
  <div><h1>Settings</h1><p>Your store name, tagline and logo.</p></div>
</div>

<form class="form-layout" method="post" action="<?= url('admin/save-settings.php') ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card">
    <div class="card-head"><h2>Store details</h2></div>
    <div class="card-body stack">
      <div class="field"><label for="website_name">Store name</label><input class="input" id="website_name" name="website_name" maxlength="60" required value="<?= e($settings['website_name']) ?>"></div>
      <div class="field"><label for="footer_desc">Tagline</label><textarea class="textarea" id="footer_desc" name="footer_desc" maxlength="255" rows="3"><?= e($settings['website_footer']) ?></textarea><span class="hint">Shown in the footer and used as the default page description for search engines.</span></div>
      <div class="alert alert-info"><?= icon('info') ?><div>Phone, email, address and opening hours are set in <code>includes/bootstrap.php</code>.</div></div>
    </div>
  </div>
  <div class="stack">
    <div class="card">
      <div class="card-head"><h2>Logo</h2></div>
      <div class="card-body image-drop">
        <div class="preview" style="aspect-ratio:3/1;background:#fff"><img id="logo-preview" src="<?= logo_url() ?>" alt="" style="mix-blend-mode:normal"></div>
        <input class="input" type="file" name="logo" accept="image/jpeg,image/png,image/webp" data-image-preview="#logo-preview" aria-label="Logo">
        <span class="hint">A wide PNG with a transparent background works best. Leave empty to keep the current logo.</span>
      </div>
    </div>
    <button class="btn btn-primary btn-lg" type="submit"><?= icon('check', 'icon-sm') ?>Save settings</button>
  </div>
</form>
<?php require __DIR__ . '/includes/layout-footer.php'; ?>
