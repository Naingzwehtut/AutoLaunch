<?php
// Only signed-in admins may use the admin panel. Include this at the top of every admin page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (($_SESSION['customer_role'] ?? '') !== 'admin') {
    $target = function_exists('url') ? url('admin/login.php') : 'login.php';
    if (!headers_sent()) {
        header('Location: ' . $target);
    } else {
        echo '<script>window.location.href = ' . json_encode($target) . ';</script>';
    }
    exit;
}
