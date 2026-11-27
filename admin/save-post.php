<?php
include_once "includes/restriction.php";
include "includes/config.php";

// Initialize error variable
$error = true; 

// Handle image upload
if (isset($_FILES['prod-img'])) {
    $file_name = $_FILES['prod-img']['name'];
    $file_size = $_FILES['prod-img']['size'];
    $file_tmp = $_FILES['prod-img']['tmp_name']; 
    $file_type = $_FILES['prod-img']['type'];
    $tmp = explode('.', $file_name);
    $file_ext = strtolower(end($tmp));
    $extensions = array("jpeg", "jpg", "png");

    if (in_array($file_ext, $extensions) === false || strpos($file_type, 'image/') === false) {
        echo "This extension isn't allowed, please choose a valid image file (jpg, jpeg, png).";
        die();
    } else if ($file_size >= 2097152) {  // 2MB
        echo "File size must be less than 2MB.";
        die();
    } else {
        // Generate unique file name
        $file_name_new = uniqid('', true) . "." . $file_ext;
        // Move the uploaded file
        if (move_uploaded_file($file_tmp, "upload/" . $file_name_new)) {
            $error = false;  // Set error to false once upload is successful
        } else {
            echo "Failed to upload the file.";
            die();
        }
    }
}

if ($error === false) {
    $today_date = date("j,n,Y");
    $author = $_SESSION['customer_name'] ?? '';

    $stmt = $conn->prepare(
        "INSERT INTO products (product_catag, product_title, product_price, discounted_price, product_desc, product_date, product_img, product_left, product_author, image_1, brand_name, model, year)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        'sssssssssssss',
        $_POST['prod-category'],
        $_POST['prod-title'],
        $_POST['prod-price'],
        $_POST['prod-discount'],
        $_POST['prod-desc'],
        $today_date,
        $file_name_new,
        $_POST['noofitem'],
        $author,
        $file_name_new,
        $_POST['prod-brand'],
        $_POST['prod-model'],
        $_POST['prod-year']
    );

    if ($stmt->execute()) {
        header("Location: post.php?success");
        exit;
    } else {
        echo "Could not save the product.";
    }

    $stmt->close();
    $conn->close();
}
?>
