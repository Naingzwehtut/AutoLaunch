<?php
// Add / edit car form. Expects $car (array of current values, empty for a new car) and $errors.
$v = fn(string $key, $default = '') => e($_SESSION['car_form_old'][$key] ?? $car[$key] ?? $default);
$isEdit = !empty($car['product_id']);
$err = fn(string $key) => isset($errors[$key]) ? '<span class="hint" style="color:var(--danger)">' . e($errors[$key]) . '</span>' : '';
?>
<form method="post" action="<?= url('admin/save-post.php') ?>" enctype="multipart/form-data" class="form-layout" novalidate>
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $car['product_id'] ?>"><?php endif; ?>

  <div class="stack">
    <div class="card">
      <div class="card-head"><h2>Basics</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field span-2"><label for="prod-title">Listing title</label><input class="input" id="prod-title" name="prod-title" required value="<?= $v('product_title') ?>" placeholder="e.g. Toyota Corolla 1.8 Hybrid"><?= $err('prod-title') ?></div>
          <div class="field"><label for="prod-category">Make</label>
            <select class="select" id="prod-category" name="prod-category">
              <?php foreach (BRANDS as $key => $label): ?><option value="<?= e($key) ?>" <?= strtolower($_SESSION['car_form_old']['product_catag'] ?? $car['product_catag'] ?? '') === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label for="prod-model">Model</label><input class="input" id="prod-model" name="prod-model" value="<?= $v('model') ?>" placeholder="e.g. Corolla"></div>
          <div class="field"><label for="prod-year">Year</label><input class="input" id="prod-year" name="prod-year" type="number" min="1950" max="<?= date('Y') + 1 ?>" value="<?= $v('year', date('Y')) ?>"><?= $err('prod-year') ?></div>
          <div class="field"><label for="prod-mileage">Mileage (km)</label><input class="input" id="prod-mileage" name="prod-mileage" type="number" min="0" step="100" value="<?= $v('mileage', '0') ?>"><span class="hint">0 for a brand-new car</span></div>
          <div class="field span-2"><label for="prod-desc">Description</label><textarea class="textarea" id="prod-desc" name="prod-desc" rows="6" placeholder="Condition, history, highlights and equipment"><?= $v('product_desc') ?></textarea><?= $err('prod-desc') ?></div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h2>Specifications</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field"><label for="prod-body">Body type</label>
            <select class="select" id="prod-body" name="prod-body"><option value="">Not set</option>
              <?php foreach (BODY_TYPES as $t): ?><option <?= ($_SESSION['car_form_old']['body_type'] ?? $car['body_type'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label for="prod-fuel">Fuel</label>
            <select class="select" id="prod-fuel" name="prod-fuel"><option value="">Not set</option>
              <?php foreach (FUEL_TYPES as $t): ?><option <?= ($_SESSION['car_form_old']['fuel_type'] ?? $car['fuel_type'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label for="prod-transmission">Gearbox</label>
            <select class="select" id="prod-transmission" name="prod-transmission"><option value="">Not set</option>
              <?php foreach (TRANSMISSIONS as $t): ?><option <?= ($_SESSION['car_form_old']['transmission'] ?? $car['transmission'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label for="prod-color">Colour</label><input class="input" id="prod-color" name="prod-color" value="<?= $v('color') ?>" placeholder="e.g. Pearl White"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="stack">
    <div class="card">
      <div class="card-head"><h2>Price and stock</h2></div>
      <div class="card-body stack">
        <div class="field"><label for="prod-price">Price ($)</label><input class="input" id="prod-price" name="prod-price" type="number" min="0" step="100" required value="<?= $v('product_price') ?>"><?= $err('prod-price') ?></div>
        <div class="field"><label for="prod-discount">Was price ($)</label><input class="input" id="prod-discount" name="prod-discount" type="number" min="0" step="100" value="<?= $v('discounted_price') !== '' ? (int) ($_SESSION['car_form_old']['discounted_price'] ?? $car['discounted_price']) : '' ?>"><span class="hint">Optional. Shown crossed out when higher than the price.</span></div>
        <div class="field"><label for="noofitem">Units in stock</label><input class="input" id="noofitem" name="noofitem" type="number" min="0" value="<?= $v('product_left', '1') ?>"></div>
        <label class="check"><input type="checkbox" name="prod-listed" value="1" <?= ((string) ($_SESSION['car_form_old']['status'] ?? $car['status'] ?? '1')) === '1' ? 'checked' : '' ?>>Show this car on the store</label>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h2>Photo</h2></div>
      <div class="card-body image-drop">
        <div class="preview"><img id="car-preview" src="<?= $isEdit ? car_image_url($car['product_img']) : url('images/car-placeholder.svg') ?>" alt=""></div>
        <input class="input" type="file" name="prod-img" accept="image/jpeg,image/png,image/webp" data-image-preview="#car-preview" aria-label="Car photo">
        <span class="hint">JPG, PNG or WebP up to 4 MB. A plain white background looks best.<?= $isEdit ? ' Leave empty to keep the current photo.' : '' ?></span>
        <?= $err('prod-img') ?>
      </div>
    </div>

    <div class="form-actions" style="justify-content:stretch">
      <a class="btn btn-outline" style="flex:1" href="<?= url('admin/post.php') ?>">Cancel</a>
      <button class="btn btn-primary" style="flex:2" type="submit"><?= icon('check', 'icon-sm') ?><?= $isEdit ? 'Save changes' : 'Add car' ?></button>
    </div>
  </div>
</form>
<?php unset($_SESSION['car_form_old']); ?>
