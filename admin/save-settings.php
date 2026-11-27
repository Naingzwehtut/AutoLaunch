<?php
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/settings.php');
}
require_csrf('admin/settings.php');

$name = mb_substr(trim((string) ($_POST['website_name'] ?? '')), 0, 60);
$tagline = mb_substr(trim((string) ($_POST['footer_desc'] ?? '')), 0, 255);
if ($name === '') {
    flash('error', 'The store name cannot be empty.');
    redirect('admin/settings.php');
}

try {
    $logo = admin_store_upload('logo', 'logo_');
} catch (RuntimeException $e) {
    flash('error', $e->getMessage());
    redirect('admin/settings.php');
}

$current = $conn->query("SELECT website_logo FROM settings LIMIT 1")->fetch_row();
$logo = $logo ?? ($current[0] ?? '');

if ($current) {
    $stmt = $conn->prepare("UPDATE settings SET website_name = ?, website_logo = ?, website_footer = ?");
} else {
    $stmt = $conn->prepare("INSERT INTO settings (website_name, website_logo, website_footer) VALUES (?, ?, ?)");
}
$stmt->bind_param('sss', $name, $logo, $tagline);
$stmt->execute();

flash('success', 'Settings saved.');
redirect('admin/settings.php');
