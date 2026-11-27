<?php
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
    $file_ext = end($tmp);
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
    session_start();
    $today_date = date("j,n,Y"); 
    $author = $_SESSION['customer_name'];

    // Escape user inputs
    $product_category = $conn->real_escape_string($_POST['prod-category']);
    $product_title = $conn->real_escape_string($_POST['prod-title']);
    $product_price = $conn->real_escape_string($_POST['prod-price']);
    $product_discount = $conn->real_escape_string($_POST['prod-discount']);
    $product_desc = $conn->real_escape_string($_POST['prod-desc']);
    $product_left = $conn->real_escape_string($_POST['noofitem']);

    $product_brand = $conn->real_escape_string($_POST['prod-brand']);
$product_model = $conn->real_escape_string($_POST['prod-model']);
$product_year = $conn->real_escape_string($_POST['prod-year']);


    // SQL query to insert data into database
    // $sql = "INSERT INTO products (product_catag, product_title, product_price, discounted_price, product_desc, product_date, product_img, product_left, product_author)
    //         VALUES ('$product_category', '$product_title', '$product_price', '$product_discount', '$product_desc', '$today_date', '$file_name_new', '$product_left', '$author')";
    // $sql = "INSERT INTO products (product_catag, product_title, product_price, discounted_price, product_desc, product_date, product_img, product_left, product_author, image_1)
    //     VALUES ('$product_category', '$product_title', '$product_price', '$product_discount', '$product_desc', '$today_date', '$file_name_new', '$product_left', '$author', '$file_name_new')";

    $sql = "INSERT INTO products (product_catag, product_title, product_price, discounted_price, product_desc, product_date, product_img, product_left, product_author, image_1, brand_name, model, year)
    VALUES ('$product_category', '$product_title', '$product_price', '$product_discount', '$product_desc', '$today_date', '$file_name_new', '$product_left', '$author', '$file_name_new', '$product_brand', '$product_model', '$product_year')";


    // Execute query
    if ($conn->query($sql) === TRUE) {
        header("Location: post.php?success");
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
