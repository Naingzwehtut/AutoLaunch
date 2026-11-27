<?php
include_once "includes/restriction.php";
include "includes/config.php";

if (empty($_FILES['logo']['name'])) {
  $file_name = basename($_POST['old_logo'] ?? '');
} else {
  $errors = array();

  $file_size = $_FILES['logo']['size'];
  $file_tmp = $_FILES['logo']['tmp_name']; // A temporary address where the file is located before processing the upload request
  $name_parts = explode('.', $_FILES['logo']['name']);
  $file_ext = strtolower(end($name_parts));

  $extensions = array("jpeg", "jpg", "png");

  if (in_array($file_ext, $extensions) === false) {
    $errors[] = "This extension file not allowed, Please choose a JPG or PNG file.";
  }

  if ($file_size > 2097152) {
    $errors[] = "File size must be 2mb or lower.";
  }

  if (empty($errors) == true) {
    // A generated name, so an upload can't overwrite another file
    $file_name = uniqid('logo_', true) . '.' . $file_ext;
    move_uploaded_file($file_tmp, "upload/" . $file_name);
  } else {
    foreach ($errors as $error) {
      echo htmlspecialchars($error) . "<br>";
    }
    die();
  }
}

$stmt = $conn->prepare("UPDATE settings SET website_name = ?, website_logo = ?, website_footer = ?");
$stmt->bind_param('sss', $_POST["website_name"], $file_name, $_POST["footer_desc"]);

if ($stmt->execute()) {
  header("location: settings.php?saved");
  exit;
} else {
  echo "Query Failed";
}
