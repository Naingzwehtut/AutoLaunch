<?php
// Cart actions. Only product ids and quantities come from the browser;
// prices and names are read from the database when the cart is shown.
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('cart.php');
}
require_csrf('cart.php');

$action = $_POST['action'] ?? '';
$productId = (int) ($_POST['product_id'] ?? 0);
$car = $productId ? find_car($productId) : null;
$current = cart_raw()[$productId] ?? 0;

switch ($action) {
    case 'add':
        if (!$car || (int) $car['product_left'] <= 0) {
            flash('error', 'Sorry, that car is no longer available.');
            redirect('cars.php');
        }
        $qty = max(1, min(10, (int) ($_POST['qty'] ?? 1)));
        cart_set($productId, min($current + $qty, (int) $car['product_left']));
        flash('success', $car['product_title'] . ' was added to your cart.');
        redirect('cart.php');
        break;

    case 'update':
        if ($car) {
            $qty = (int) ($_POST['qty'] ?? $current);
            cart_set($productId, min($qty, (int) $car['product_left']));
        }
        redirect('cart.php');
        break;

    case 'remove':
        cart_set($productId, 0);
        flash('info', 'The car was removed from your cart.');
        redirect('cart.php');
        break;

    case 'clear':
        unset($_SESSION['cart']);
        redirect('cart.php');
        break;
}

redirect('cart.php');
