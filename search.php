<?php
// Old search page: send visitors to the car listing with the same search.
require __DIR__ . '/includes/bootstrap.php';
$term = $_POST['search'] ?? $_GET['search'] ?? $_GET['catag'] ?? '';
redirect('cars.php' . ($term !== '' ? '?q=' . rawurlencode((string) $term) : ''));
