<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/users.php');
}
require_csrf('admin/users.php');

$id = (int) ($_POST['id'] ?? 0);
if ($id === current_user_id()) {
    flash('error', 'You cannot delete your own account while signed in.');
    redirect('admin/users.php');
}
$stmt = $conn->prepare("DELETE FROM customer WHERE customer_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
flash($stmt->affected_rows ? 'success' : 'error', $stmt->affected_rows ? 'The account was deleted.' : 'That account was already deleted.');
redirect('admin/users.php');
