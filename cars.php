<?php
require __DIR__ . '/includes/bootstrap.php';

$filters = car_filters_from_request($_GET);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;
$result = search_cars($filters, $page, $perPage);
$cars = $result['cars'];
$total = $result['total'];
$pages = max(1, (int) ceil($total / $perPage));

// Link to this page with some filters changed.
function cars_link(array $filters, array $changes = []): string
{
    $query = array_filter(array_merge($filters, $changes), fn($v) => $v !== '' && $v !== null && $v !== 'newest');
    return url('cars.php' . ($query ? '?' . http_build_query($query) : ''));
}

$heading = 'All cars';
if ($filters['brand']) {
    $heading = brand_label($filters['brand']) . ' cars';
} elseif ($filters['body']) {
    $heading = $filters['body'] . 's';
} elseif ($filters['q'] !== '') {
    $heading = 'Results for "' . $filters['q'] . '"';
}

$labels = [
    'q' => fn($v) => '"' . $v . '"',
    'brand' => fn($v) => brand_label($v),
    'body' => fn($v) => $v,
    'fuel' => fn($v) => $v,
    'transmission' => fn($v) => $v,
    'min_price' => fn($v) => 'From ' . money($v),
    'max_price' => fn($v) => 'Up to ' . money($v),
    'min_year' => fn($v) => $v . ' or newer',
    'condition' => fn($v) => ucfirst($v),
];
$active = [];
foreach ($labels as $key => $label) {
    if ($filters[$key] !== '' && $filters[$key] !== null) {
        $active[$key] = $label($filters[$key]);
    }
}

$activeNav = 'cars';
$pageTitle = $heading;
$pageDescription = 'Browse ' . $total . ' cars for sale. Filter by make, body type, fuel, price and year.';
require __DIR__ . '/includes/layout/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <a href="<?= url('index.php') ?>">Home</a><?= icon('chevron-right', 'icon-sm') ?>
      <?php if ($active): ?><a href="<?= url('cars.php') ?>">Cars</a><?= icon('chevron-right', 'icon-sm') ?><span><?= e($heading) ?></span>
      <?php else: ?><span>Cars</span><?php endif; ?>
    </nav>
    <h1><?= e($heading) ?></h1>
    <p>Inspected cars with clear prices. Use the filters to narrow it down.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container listing">
    <aside class="filters" id="filters" aria-label="Filters">
      <form class="card" action="<?= url('cars.php') ?>" method="get">
        <div class="card-body">
          <div class="filters-title">
            <h2><?= icon('filter', 'icon-sm') ?>Filters</h2>
            <?php if ($active): ?><a class="small" href="<?= url('cars.php') ?>">Clear all</a><?php endif; ?>
          </div>
          <div class="filter-group">
            <label class="label" for="q">Keyword</label>
            <input class="input" id="q" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="e.g. Civic, X5, hybrid">
          </div>
          <div class="filter-group">
            <label class="label" for="brand">Make</label>
            <select class="select" id="brand" name="brand">
              <option value="">Any make</option>
              <?php foreach (BRANDS as $key => $label): ?><option value="<?= e($key) ?>" <?= $filters['brand'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <label class="label" for="body">Body type</label>
            <select class="select" id="body" name="body">
              <option value="">Any body type</option>
              <?php foreach (BODY_TYPES as $type): ?><option <?= $filters['body'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <span class="label">Price</span>
            <div class="range-row">
              <input class="input" type="number" name="min_price" min="0" step="1000" placeholder="Min" aria-label="Minimum price" value="<?= e($filters['min_price']) ?>">
              <input class="input" type="number" name="max_price" min="0" step="1000" placeholder="Max" aria-label="Maximum price" value="<?= e($filters['max_price']) ?>">
            </div>
          </div>
          <div class="filter-group">
            <label class="label" for="min_year">Year from</label>
            <select class="select" id="min_year" name="min_year">
              <option value="">Any year</option>
              <?php for ($y = (int) date('Y') + 1; $y >= 2015; $y--): ?><option <?= $filters['min_year'] === $y ? 'selected' : '' ?>><?= $y ?></option><?php endfor; ?>
            </select>
          </div>
          <div class="filter-group">
            <label class="label" for="fuel">Fuel</label>
            <select class="select" id="fuel" name="fuel">
              <option value="">Any fuel</option>
              <?php foreach (FUEL_TYPES as $type): ?><option <?= $filters['fuel'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <label class="label" for="transmission">Gearbox</label>
            <select class="select" id="transmission" name="transmission">
              <option value="">Any gearbox</option>
              <?php foreach (TRANSMISSIONS as $type): ?><option <?= $filters['transmission'] === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="filter-group">
            <span class="label">Condition</span>
            <label class="check"><input type="radio" name="condition" value="" <?= $filters['condition'] === '' ? 'checked' : '' ?>>New and used</label>
            <label class="check"><input type="radio" name="condition" value="new" <?= $filters['condition'] === 'new' ? 'checked' : '' ?>>New only</label>
            <label class="check"><input type="radio" name="condition" value="used" <?= $filters['condition'] === 'used' ? 'checked' : '' ?>>Used only</label>
          </div>
          <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
          <button class="btn btn-primary btn-block" type="submit">Show results</button>
        </div>
      </form>
    </aside>

    <div>
      <div class="listing-bar">
        <span class="result-count"><strong><?= $total ?></strong> <?= $total === 1 ? 'car' : 'cars' ?> found</span>
        <div style="display:flex;gap:10px;align-items:center">
          <button class="btn btn-outline btn-sm filters-toggle" type="button" data-toggle-target="#filters"><?= icon('filter', 'icon-sm') ?>Filters</button>
          <form action="<?= url('cars.php') ?>" method="get">
            <?php foreach ($filters as $key => $value): if ($key !== 'sort' && $value !== '' && $value !== null): ?>
              <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
            <?php endif; endforeach; ?>
            <label class="small muted nowrap" for="sort">Sort by</label>
            <select class="select" id="sort" name="sort" data-autosubmit>
              <?php foreach (['newest' => 'Newest listed', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'year_desc' => 'Year: newest first', 'mileage_asc' => 'Mileage: lowest first'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
            <noscript><button class="btn btn-outline btn-sm" type="submit">Apply</button></noscript>
          </form>
        </div>
      </div>

      <?php if ($active): ?>
        <div class="active-filters">
          <?php foreach ($active as $key => $label): ?>
            <a href="<?= cars_link($filters, [$key => '', 'page' => null]) ?>" aria-label="Remove filter <?= e($label) ?>"><?= e($label) ?><?= icon('close', 'icon-sm') ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($cars): ?>
        <div class="car-grid">
          <?php foreach ($cars as $car) { include __DIR__ . '/includes/layout/car-card.php'; } ?>
        </div>

        <?php if ($pages > 1): ?>
          <nav class="pagination" aria-label="Pages">
            <?php if ($page > 1): ?><a href="<?= cars_link($filters, ['page' => $page - 1]) ?>" aria-label="Previous page"><?= icon('chevron-left', 'icon-sm') ?></a>
            <?php else: ?><span class="is-disabled"><?= icon('chevron-left', 'icon-sm') ?></span><?php endif; ?>
            <?php for ($p = 1; $p <= $pages; $p++): ?>
              <?php if ($p === $page): ?><span class="is-current" aria-current="page"><?= $p ?></span>
              <?php else: ?><a href="<?= cars_link($filters, ['page' => $p]) ?>"><?= $p ?></a><?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $pages): ?><a href="<?= cars_link($filters, ['page' => $page + 1]) ?>" aria-label="Next page"><?= icon('chevron-right', 'icon-sm') ?></a>
            <?php else: ?><span class="is-disabled"><?= icon('chevron-right', 'icon-sm') ?></span><?php endif; ?>
          </nav>
        <?php endif; ?>
      <?php else: ?>
        <div class="empty-state">
          <div class="empty-icon"><?= icon('search', 'icon-lg') ?></div>
          <h2>No cars match those filters</h2>
          <p>Try removing a filter or widening the price range. New stock arrives every week.</p>
          <a class="btn btn-primary" href="<?= url('cars.php') ?>">See all cars</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout/footer.php'; ?>
