<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/post.php');
}
require_csrf('admin/post.php');

$id = (int) ($_POST['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
flash($stmt->affected_rows ? 'success' : 'error', $stmt->affected_rows ? 'The car was deleted.' : 'That car was already deleted.');
redirect('admin/post.php');
