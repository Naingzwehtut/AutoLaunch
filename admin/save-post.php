<?php
// Creates a car (no id) or updates one (with id) from the admin car form.
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/post.php');
}
$id = (int) ($_POST['id'] ?? 0);
$back = $id ? 'admin/update-post.php?id=' . $id : 'admin/add-post.php';
require_csrf($back);

$in = fn(string $key) => trim((string) ($_POST[$key] ?? ''));
$intOrNull = fn(string $key) => $in($key) === '' ? null : (int) $in($key);
$pickOrNull = fn(string $key, array $allowed) => in_array($in($key), $allowed, true) ? $in($key) : null;

$data = [
    'product_title' => $in('prod-title'),
    'product_catag' => isset(BRANDS[$in('prod-category')]) ? $in('prod-category') : '',
    'model' => $in('prod-model'),
    'year' => $intOrNull('prod-year'),
    'mileage' => $intOrNull('prod-mileage') ?? 0,
    'product_desc' => $in('prod-desc'),
    'body_type' => $pickOrNull('prod-body', BODY_TYPES),
    'fuel_type' => $pickOrNull('prod-fuel', FUEL_TYPES),
    'transmission' => $pickOrNull('prod-transmission', TRANSMISSIONS),
    'color' => $in('prod-color'),
    'product_price' => (int) $in('prod-price'),
    'discounted_price' => $intOrNull('prod-discount'),
    'product_left' => max(0, (int) $in('noofitem')),
    'status' => isset($_POST['prod-listed']) ? '1' : '0',
];
$data['brand_name'] = BRANDS[$data['product_catag']] ?? '';

$errors = [];
if (mb_strlen($data['product_title']) < 3) $errors['prod-title'] = 'Enter a title of at least 3 characters.';
if ($data['product_price'] <= 0) $errors['prod-price'] = 'Enter a price above zero.';
if ($data['year'] !== null && ($data['year'] < 1950 || $data['year'] > (int) date('Y') + 1)) $errors['prod-year'] = 'Enter a realistic year.';
if (mb_strlen($data['product_desc']) < 10) $errors['prod-desc'] = 'Add a short description (at least 10 characters).';

$image = null;
if (!$errors) {
    try {
        $image = admin_store_upload('prod-img');
    } catch (RuntimeException $e) {
        $errors['prod-img'] = $e->getMessage();
    }
}
if (!$id && !$image && !$errors) {
    $errors['prod-img'] = 'Choose a photo for the car.';
}

if ($errors) {
    $_SESSION['car_form_errors'] = $errors;
    $_SESSION['car_form_old'] = $data;
    flash('error', 'Please fix the highlighted fields.');
    redirect($back);
}

$common = [
    $data['product_catag'], $data['product_title'], $data['product_price'], $data['product_desc'], $data['product_left'],
    $data['discounted_price'], $data['brand_name'], $data['model'], $data['year'], $data['mileage'],
    $data['fuel_type'], $data['transmission'], $data['body_type'], $data['color'], $data['status'],
];
$commonTypes = 'ssisidssiisssss';

if ($id) {
    $sql = "UPDATE products SET product_catag = ?, product_title = ?, product_price = ?, product_desc = ?, product_left = ?,
            discounted_price = ?, brand_name = ?, model = ?, year = ?, mileage = ?, fuel_type = ?, transmission = ?, body_type = ?, color = ?, status = ?";
    $params = $common;
    $types = $commonTypes;
    if ($image) {
        $sql .= ", product_img = ?, image_1 = ?";
        array_push($params, $image, $image);
        $types .= 'ss';
    }
    $sql .= " WHERE product_id = ?";
    $params[] = $id;
    $types .= 'i';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    flash('success', $data['product_title'] . ' was updated.');
} else {
    $author = $_SESSION['customer_name'] ?? 'Admin';
    $date = date('j,n,Y');
    $stmt = $conn->prepare("INSERT INTO products (product_catag, product_title, product_price, product_desc, product_left,
            discounted_price, brand_name, model, year, mileage, fuel_type, transmission, body_type, color, status,
            product_img, image_1, product_author, product_date)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param($commonTypes . 'ssss', ...[...$common, $image, $image, $author, $date]);
    $stmt->execute();
    flash('success', $data['product_title'] . ' was added to the store.');
}

redirect('admin/post.php');
