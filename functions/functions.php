<?php
    require_once './includes/config.php';
    function get_category_bar_products(){
        global $conn;
        $query = "SELECT * FROM category_bar WHERE category_bar.category_status = 1";

        return $result = mysqli_query($conn, $query);
    }
    function get_categories(){
        global $conn;
        $query = "SELECT * FROM category WHERE category.status = 1";

        return $result = mysqli_query($conn, $query);
    }
    function get_Car_category(){
        global $conn;
        $query = "SELECT * FROM Car WHERE Car.car_status = 1";

        return $result = mysqli_query($conn, $query);
    }
    // get best sellers form product table
    function get_best_sellers(){
        global $conn;
        $query = "SELECT * FROM products LIMIT 5;";
        return $result = mysqli_query($conn, $query);
    }
    // get new sellers
    function get_new_arrivals(){
        global $conn;
        $query = "SELECT * FROM products LIMIT 8 OFFSET 0;";
        return $result = mysqli_query($conn, $query);
    }

    // get trending products
    function get_trending_products(){
        global $conn;
        $query = "SELECT * FROM products LIMIT 8 OFFSET 8;";
        return $result = mysqli_query($conn, $query);
    }

    // get top rated products
    function get_top_rated_products(){
        global $conn;
        $query = "SELECT * FROM products LIMIT 8 OFFSET 16;";

        return $result = mysqli_query($conn, $query);
    }

    function get_product($id){
        global $conn;
        $id = (int) $id;
        $stmt = $conn->prepare("SELECT * FROM products WHERE products.product_id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result();
    }
    function get_items_by_category_items($category){
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM products WHERE products.product_catag = ? AND products.status = 1");
        $stmt->bind_param('s', $category);
        $stmt->execute();
        return $stmt->get_result();
    }
?>