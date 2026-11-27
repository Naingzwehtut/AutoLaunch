<?php
require __DIR__ . '/includes/bootstrap.php';

$cart = $_SESSION['cart'] ?? [];
$_SESSION = [];
session_regenerate_id(true);
// Signing out keeps the cart, so a shopper doesn't lose it.
$_SESSION['cart'] = $cart;
flash('info', 'You have been signed out.');
redirect('index.php');
