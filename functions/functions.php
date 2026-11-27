<?php
// Car queries used by the storefront. All values are bound as parameters.

// Filters read from the query string, cleaned up.
function car_filters_from_request(array $query): array
{
    $pick = function (string $key, array $allowed) use ($query): string {
        $value = trim((string) ($query[$key] ?? ''));
        foreach ($allowed as $option) {
            if (strcasecmp($option, $value) === 0) {
                return $option;
            }
        }
        return '';
    };
    $int = function (string $key) use ($query): ?int {
        $value = preg_replace('/[^0-9]/', '', (string) ($query[$key] ?? ''));
        return $value === '' ? null : (int) $value;
    };

    return [
        'q' => mb_substr(trim((string) ($query['q'] ?? '')), 0, 80),
        'brand' => $pick('brand', array_keys(BRANDS)),
        'body' => $pick('body', BODY_TYPES),
        'fuel' => $pick('fuel', FUEL_TYPES),
        'transmission' => $pick('transmission', TRANSMISSIONS),
        'min_price' => $int('min_price'),
        'max_price' => $int('max_price'),
        'min_year' => $int('min_year'),
        'condition' => $pick('condition', ['new', 'used']),
        'sort' => $pick('sort', ['newest', 'price_asc', 'price_desc', 'year_desc', 'mileage_asc']) ?: 'newest',
    ];
}

// Returns ['cars' => rows, 'total' => int] for one page of results.
function search_cars(array $f, int $page = 1, int $perPage = 12): array
{
    global $conn;
    $where = ['status = 1'];
    $types = '';
    $params = [];

    if ($f['q'] !== '') {
        foreach (preg_split('/\s+/', $f['q']) as $word) {
            $where[] = '(product_title LIKE ? OR brand_name LIKE ? OR model LIKE ? OR product_catag LIKE ? OR body_type LIKE ?)';
            $like = '%' . $word . '%';
            array_push($params, $like, $like, $like, $like, $like);
            $types .= 'sssss';
        }
    }
    $exact = ['brand' => 'product_catag', 'body' => 'body_type', 'fuel' => 'fuel_type', 'transmission' => 'transmission'];
    foreach ($exact as $key => $column) {
        if ($f[$key] !== '') {
            $where[] = "$column = ?";
            $params[] = $f[$key];
            $types .= 's';
        }
    }
    if ($f['min_price'] !== null) { $where[] = 'product_price >= ?'; $params[] = $f['min_price']; $types .= 'i'; }
    if ($f['max_price'] !== null) { $where[] = 'product_price <= ?'; $params[] = $f['max_price']; $types .= 'i'; }
    if ($f['min_year'] !== null) { $where[] = 'year >= ?'; $params[] = $f['min_year']; $types .= 'i'; }
    if ($f['condition'] === 'new') { $where[] = 'COALESCE(mileage, 0) = 0'; }
    if ($f['condition'] === 'used') { $where[] = 'mileage > 0'; }

    $orderBy = [
        'newest' => 'product_id DESC',
        'price_asc' => 'product_price ASC',
        'price_desc' => 'product_price DESC',
        'year_desc' => 'year DESC, product_id DESC',
        'mileage_asc' => 'COALESCE(mileage, 0) ASC',
    ][$f['sort']];

    $whereSql = implode(' AND ', $where);

    $count = $conn->prepare("SELECT COUNT(*) FROM products WHERE $whereSql");
    if ($types !== '') {
        $count->bind_param($types, ...$params);
    }
    $count->execute();
    $total = (int) $count->get_result()->fetch_row()[0];

    $offset = max(0, ($page - 1) * $perPage);
    $stmt = $conn->prepare("SELECT * FROM products WHERE $whereSql ORDER BY $orderBy LIMIT ?, ?");
    $stmt->bind_param($types . 'ii', ...[...$params, $offset, $perPage]);
    $stmt->execute();

    return ['cars' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'total' => $total];
}

function latest_cars(int $limit = 8): array
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE status = 1 AND product_left > 0 ORDER BY product_id DESC LIMIT ?");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function deal_cars(int $limit = 4): array
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE status = 1 AND product_left > 0 AND discounted_price > product_price ORDER BY (discounted_price - product_price) DESC LIMIT ?");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function similar_cars(array $car, int $limit = 4): array
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE status = 1 AND product_id <> ? AND (product_catag = ? OR body_type = ?) ORDER BY product_catag = ? DESC, ABS(product_price - ?) ASC LIMIT ?");
    $id = (int) $car['product_id'];
    $price = (int) $car['product_price'];
    $body = (string) ($car['body_type'] ?? '');
    $stmt->bind_param('isssii', $id, $car['product_catag'], $body, $car['product_catag'], $price, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Per brand key: how many cars, and a photo of one of them for the brand tile.
function brand_summaries(): array
{
    global $conn;
    $brands = [];
    foreach (BRANDS as $key => $label) {
        $brands[$key] = ['label' => $label, 'count' => 0, 'image' => null];
    }
    $rows = $conn->query("SELECT LOWER(product_catag) AS brand, COUNT(*) AS n, MAX(product_price) AS top_price FROM products WHERE status = 1 GROUP BY LOWER(product_catag)");
    foreach ($rows as $row) {
        if (!isset($brands[$row['brand']])) {
            continue;
        }
        $brands[$row['brand']]['count'] = (int) $row['n'];
        $stmt = $conn->prepare("SELECT product_img FROM products WHERE status = 1 AND LOWER(product_catag) = ? AND product_price = ? LIMIT 1");
        $stmt->bind_param('si', $row['brand'], $row['top_price']);
        $stmt->execute();
        $brands[$row['brand']]['image'] = $stmt->get_result()->fetch_row()[0] ?? null;
    }
    return $brands;
}

function brand_counts(): array
{
    return array_map(fn($b) => $b['count'], brand_summaries());
}

function inventory_stats(): array
{
    global $conn;
    return $conn->query("SELECT COUNT(*) AS cars, COUNT(DISTINCT LOWER(product_catag)) AS brands, MIN(product_price) AS min_price FROM products WHERE status = 1")->fetch_assoc();
}

// Kept for older pages that still call it.
function get_product($id)
{
    global $conn;
    $id = (int) $id;
    $stmt = $conn->prepare("SELECT * FROM products WHERE products.product_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result();
}
