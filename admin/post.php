<?php
require __DIR__ . '/includes/bootstrap.php';

$q = trim((string) ($_GET['q'] ?? ''));
$brand = isset(BRANDS[$_GET['brand'] ?? '']) ? $_GET['brand'] : '';
$stockFilter = in_array($_GET['stock'] ?? '', ['low', 'out'], true) ? $_GET['stock'] : '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;

$where = ['1 = 1'];
$types = '';
$params = [];
if ($q !== '') {
    $where[] = '(product_title LIKE ? OR model LIKE ? OR brand_name LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
    $types .= 'sss';
}
if ($brand !== '') { $where[] = 'product_catag = ?'; $params[] = $brand; $types .= 's'; }
if ($stockFilter === 'low') { $where[] = 'product_left BETWEEN 1 AND 1'; }
if ($stockFilter === 'out') { $where[] = 'product_left <= 0'; }
$whereSql = implode(' AND ', $where);

$count = $conn->prepare("SELECT COUNT(*) FROM products WHERE $whereSql");
if ($types) $count->bind_param($types, ...$params);
$count->execute();
$total = (int) $count->get_result()->fetch_row()[0];
$pages = max(1, (int) ceil($total / $perPage));

$offset = ($page - 1) * $perPage;
$stmt = $conn->prepare("SELECT * FROM products WHERE $whereSql ORDER BY product_id DESC LIMIT ?, ?");
$stmt->bind_param($types . 'ii', ...[...$params, $offset, $perPage]);
$stmt->execute();
$cars = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

function admin_cars_link(array $changes): string
{
    $query = array_filter(array_merge(['q' => $_GET['q'] ?? '', 'brand' => $_GET['brand'] ?? '', 'stock' => $_GET['stock'] ?? ''], $changes), fn($v) => $v !== '' && $v !== null);
    return url('admin/post.php' . ($query ? '?' . http_build_query($query) : ''));
}

$adminTitle = 'Cars';
$adminNav = 'cars';
require __DIR__ . '/includes/layout-header.php';
?>

<div class="admin-page-head">
  <div><h1>Cars</h1><p><?= $total ?> <?= $total === 1 ? 'car' : 'cars' ?> in your inventory.</p></div>
  <div class="actions"><a class="btn btn-primary" href="<?= url('admin/add-post.php') ?>"><?= icon('plus', 'icon-sm') ?>Add a car</a></div>
</div>

<div class="card">
  <form class="toolbar" method="get" action="<?= url('admin/post.php') ?>">
    <div class="search"><?= icon('search', 'icon-sm') ?><input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Search by title or model" aria-label="Search cars"></div>
    <select class="select" name="brand" aria-label="Brand" data-autosubmit>
      <option value="">All brands</option>
      <?php foreach (BRANDS as $key => $label): ?><option value="<?= e($key) ?>" <?= $brand === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select>
    <select class="select" name="stock" aria-label="Stock" data-autosubmit>
      <option value="">Any stock</option>
      <option value="low" <?= $stockFilter === 'low' ? 'selected' : '' ?>>Last one</option>
      <option value="out" <?= $stockFilter === 'out' ? 'selected' : '' ?>>Sold out</option>
    </select>
    <button class="btn btn-outline btn-sm" type="submit">Filter</button>
    <?php if ($q || $brand || $stockFilter): ?><a class="btn btn-ghost btn-sm" href="<?= url('admin/post.php') ?>">Reset</a><?php endif; ?>
  </form>

  <?php if ($cars): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th></th><th>Car</th><th>Brand</th><th>Year</th><th class="text-right">Price</th><th>Stock</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($cars as $car): $stock = (int) $car['product_left']; ?>
            <tr>
              <td style="width:88px"><div class="thumb"><img src="<?= car_image_url($car['product_img']) ?>" alt=""></div></td>
              <td><span class="cell-title"><?= e($car['product_title']) ?></span><br><span class="muted small">AL-<?= str_pad((string) $car['product_id'], 5, '0', STR_PAD_LEFT) ?><?= $car['body_type'] ? ' &middot; ' . e($car['body_type']) : '' ?></span></td>
              <td><?= e(brand_label($car['product_catag'])) ?></td>
              <td><?= e($car['year'] ?? '-') ?></td>
              <td class="text-right nowrap"><strong style="color:var(--ink)"><?= money($car['product_price']) ?></strong><?php if (car_was_price($car)): ?><br><span class="price-was" style="margin:0"><?= money($car['discounted_price']) ?></span><?php endif; ?></td>
              <td><span class="badge <?= $stock <= 0 ? 'badge-danger' : ($stock === 1 ? 'badge-warning' : 'badge-success') ?>"><?= $stock <= 0 ? 'Sold out' : $stock . ' in stock' ?></span></td>
              <td><?= (string) $car['status'] === '1' ? '<span class="badge badge-brand">Listed</span>' : '<span class="badge">Hidden</span>' ?></td>
              <td>
                <div class="actions">
                  <a class="btn btn-ghost btn-xs" href="<?= car_url($car) ?>" target="_blank" rel="noopener" title="View on store"><?= icon('eye', 'icon-sm') ?></a>
                  <a class="btn btn-outline btn-xs" href="<?= url('admin/update-post.php?id=' . (int) $car['product_id']) ?>"><?= icon('edit', 'icon-sm') ?>Edit</a>
                  <form method="post" action="<?= url('admin/remove-post.php') ?>" data-confirm="Delete <?= e($car['product_title']) ?>? This cannot be undone.">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $car['product_id'] ?>">
                    <button class="btn btn-soft-danger btn-xs" type="submit" title="Delete"><?= icon('trash', 'icon-sm') ?></button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="card-body"><div class="empty-state" style="border:0"><div class="empty-icon"><?= icon('car', 'icon-lg') ?></div><h2>No cars found</h2><p>Try a different search, or add your first car.</p><a class="btn btn-primary" href="<?= url('admin/add-post.php') ?>">Add a car</a></div></div>
  <?php endif; ?>
</div>

<?php if ($pages > 1): ?>
  <nav class="pagination" aria-label="Pages" style="margin-top:0">
    <?php for ($p = 1; $p <= $pages; $p++): ?>
      <?= $p === $page ? '<span class="is-current">' . $p . '</span>' : '<a href="' . admin_cars_link(['page' => $p]) . '">' . $p . '</a>' ?>
    <?php endfor; ?>
  </nav>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout-footer.php'; ?>
