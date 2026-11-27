<?php
// Loaded at the top of every storefront and admin page.
// Starts the session, connects to the database and provides the shared helpers.

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/icons.php';

// ---------------------------------------------------------------------------
// Site settings
// ---------------------------------------------------------------------------

$site = [
    'name' => 'AutoLaunch',
    'logo' => '',
    'tagline' => 'Quality new and pre-owned cars, inspected and ready to drive.',
    // Contact details shown in the header, footer and contact page. Edit them here.
    'address' => 'Prachathipat, Thanyaburi District, Pathum Thani',
    'phone' => '123 456-789',
    'email' => 'info@autolaunch.com',
    'hours' => 'Mon - Sat, 9:00 - 18:00',
];

$settingsRow = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
if ($settingsRow) {
    $site['name'] = $settingsRow['website_name'] ?: $site['name'];
    $site['logo'] = $settingsRow['website_logo'] ?? '';
    $site['tagline'] = $settingsRow['website_footer'] ?: $site['tagline'];
}

// Pages written before the redesign read these.
$_SESSION['web-name'] = $site['name'];
$_SESSION['web-img'] = $site['logo'];
$_SESSION['web-footer'] = $site['tagline'];

// ---------------------------------------------------------------------------
// Output helpers
// ---------------------------------------------------------------------------

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '$' . number_format((float) $amount, 0);
}

function base_path(): string
{
    // Works whether the site lives at the domain root or in a folder (XAMPP: /AutoLaunch/).
    static $base = null;
    if ($base === null) {
        $root = str_replace('\\', '/', realpath(dirname(__DIR__)));
        $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
        $base = ($docRoot !== '' && str_starts_with($root, $docRoot)) ? substr($root, strlen($docRoot)) : '';
        $base = rtrim($base, '/');
    }
    return $base;
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function logo_url(): string
{
    global $site;
    $custom = $site['logo'] ? __DIR__ . '/../admin/upload/' . basename($site['logo']) : '';
    if ($custom && is_file($custom)) {
        return url('admin/upload/' . rawurlencode(basename($site['logo'])));
    }
    return url('images/logo.png');
}

function car_image_url(?string $file): string
{
    if ($file && is_file(__DIR__ . '/../admin/upload/' . basename($file))) {
        return url('admin/upload/' . rawurlencode(basename($file)));
    }
    return url('images/car-placeholder.svg');
}

function redirect(string $path): void
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}

// ---------------------------------------------------------------------------
// Flash messages: set before a redirect, shown once on the next page
// ---------------------------------------------------------------------------

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ---------------------------------------------------------------------------
// CSRF protection for every form that changes something
// ---------------------------------------------------------------------------

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && $sent !== '' && hash_equals(csrf_token(), $sent);
}

// Stop a POST request whose CSRF token is missing or wrong.
function require_csrf(string $backTo = 'index.php'): void
{
    if (!csrf_valid()) {
        flash('error', 'Your session expired. Please try again.');
        redirect($backTo);
    }
}

// ---------------------------------------------------------------------------
// Signed-in customer
// ---------------------------------------------------------------------------

function current_user_id(): ?int
{
    return isset($_SESSION['id']) ? (int) $_SESSION['id'] : null;
}

function is_admin(): bool
{
    return ($_SESSION['customer_role'] ?? '') === 'admin';
}

function current_user(): ?array
{
    global $conn;
    static $user = false;
    if ($user === false) {
        $user = null;
        if ($id = current_user_id()) {
            $stmt = $conn->prepare("SELECT customer_id, customer_fname, customer_email, customer_phone, customer_address, customer_role FROM customer WHERE customer_id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc() ?: null;
        }
    }
    return $user;
}

function sign_in(array $customer): void
{
    session_regenerate_id(true);
    $_SESSION['id'] = (int) $customer['customer_id'];
    $_SESSION['customer_role'] = $customer['customer_role'];
    $_SESSION['customer_name'] = $customer['customer_fname'];
    $_SESSION['customer_email'] = $customer['customer_email'];
    if ($customer['customer_role'] === 'admin') {
        $_SESSION['logged-in'] = '1';
    }
}

function require_login(string $returnTo): void
{
    if (!current_user_id()) {
        flash('info', 'Please sign in to continue.');
        redirect('login.php?next=' . rawurlencode($returnTo));
    }
}

// Only allow redirects back into this site.
function safe_next(?string $next, string $fallback = 'profile.php'): string
{
    if (!$next || !preg_match('#^[A-Za-z0-9_\-./?=&%]+$#', $next) || str_contains($next, '//') || str_starts_with($next, '/')) {
        return $fallback;
    }
    return $next;
}

// ---------------------------------------------------------------------------
// Cars
// ---------------------------------------------------------------------------

// Brand key => display name. Keys match products.product_catag.
const BRANDS = [
    'toyota' => 'Toyota',
    'honda' => 'Honda',
    'bmw' => 'BMW',
    'mercedes' => 'Mercedes-Benz',
    'suzuki' => 'Suzuki',
];

const BODY_TYPES = ['Sedan', 'SUV', 'Hatchback', 'Coupe', 'Convertible', 'MPV', 'Pickup'];
const FUEL_TYPES = ['Petrol', 'Diesel', 'Hybrid', 'Electric'];
const TRANSMISSIONS = ['Automatic', 'Manual'];

function brand_label(?string $key): string
{
    return BRANDS[strtolower((string) $key)] ?? ucfirst((string) $key);
}

function find_car(int $id): ?array
{
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ? AND status = 1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

function car_url(array $car): string
{
    return url('viewdetail.php?id=' . (int) $car['product_id']);
}

// The "was" price, only when it is higher than the selling price.
function car_was_price(array $car): ?float
{
    $was = (float) ($car['discounted_price'] ?? 0);
    return $was > (float) $car['product_price'] ? $was : null;
}

// ---------------------------------------------------------------------------
// Cart: the session keeps product ids and quantities only.
// Names and prices always come from the database, so they can't be changed in the browser.
// ---------------------------------------------------------------------------

function cart_raw(): array
{
    $cart = [];
    foreach ($_SESSION['cart'] ?? [] as $id => $qty) {
        if ((int) $id > 0 && (int) $qty > 0) {
            $cart[(int) $id] = (int) $qty;
        }
    }
    return $cart;
}

function cart_set(int $productId, int $qty): void
{
    if ($qty <= 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId] = min($qty, 10);
    }
}

function cart_count(): int
{
    return array_sum(cart_raw());
}

function cart_items(): array
{
    global $conn;
    $cart = cart_raw();
    if (!$cart) {
        return [];
    }
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE status = 1 AND product_id IN ($placeholders)");
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $items = [];
    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $car) {
        $qty = min($cart[(int) $car['product_id']], max(1, (int) $car['product_left']));
        $items[] = [
            'car' => $car,
            'qty' => $qty,
            'line_total' => (float) $car['product_price'] * $qty,
        ];
    }
    return $items;
}

function cart_total(array $items): float
{
    return array_sum(array_column($items, 'line_total'));
}

require_once __DIR__ . '/../functions/functions.php';
