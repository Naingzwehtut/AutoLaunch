<?php
// Old category page: send visitors to the car listing filtered by brand.
require __DIR__ . '/includes/bootstrap.php';
$brand = strtolower((string) ($_GET['category'] ?? ''));
redirect('cars.php' . (isset(BRANDS[$brand]) ? '?brand=' . rawurlencode($brand) : ''));
