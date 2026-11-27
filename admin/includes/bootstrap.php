<?php
// Loaded at the top of every admin page except login: shared helpers plus the admin-only check.
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/restriction.php';

function admin_unread_messages(): int
{
    global $conn;
    return (int) $conn->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetch_row()[0];
}

// Save an uploaded car or logo image into admin/upload. Returns the new file name,
// null when no file was chosen, or throws with a message for the user.
function admin_store_upload(string $field, string $prefix = 'car_'): ?string
{
    $file = $_FILES[$field] ?? null;
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image could not be uploaded. Please try again.');
    }
    if ($file['size'] > 4 * 1024 * 1024) {
        throw new RuntimeException('The image must be 4 MB or smaller.');
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime])) {
        throw new RuntimeException('Please choose a JPG, PNG or WebP image.');
    }
    $name = $prefix . bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../upload/' . $name)) {
        throw new RuntimeException('The image could not be saved.');
    }
    return $name;
}
