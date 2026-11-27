<?php 
    include_once('./includes/headerNav.php');
    include_once('./includes/restriction.php');

    //this will provide previous user value before updating 
    include "includes/config.php";
    $product_id = (int) ($_GET['id'] ?? 0);
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    // output data of each row
    $row = $result->fetch_assoc();
    $_SESSION['previous_title'] = $row['product_title'];
    $_SESSION['previous_desc'] = $row['product_desc'];
    $_SESSION['previous_catag'] = $row['product_catag'];
    $_SESSION['previous_price'] = $row['product_price'];
    $_SESSION['previous_discount'] = $row['discounted_price'];
    $_SESSION['previous_no'] = $row['product_left'];
    $_SESSION['previous_img'] = $row['product_img'];
    $_SESSION['previous_brand'] = $row['brand_name'];  // Brand
    $_SESSION['previous_model'] = $row['model'];  // Model
    $_SESSION['previous_year'] = $row['year'];    // Year
    $conn->close();
?>
<head>
    <style>
        .content-box-post {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .update{
            border: 1px solid black;
            width: 80%;
            padding: 25px;
            border-radius: 16px;
            background-color: #f1f1f1;
        }
    </style>
</head>

<div class="content-box-post">
    <div class="update">
        <h5>Edit post here</h5>
        <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST" class="row g-3">
            <div class="col-12">
                <label for="inputAddress" class="form-label">Title</label>
                <input
                    class="form-control"
                    type="text"
                    name="title"
                    value="<?php echo $_SESSION['previous_title'] ?>"
                    
                />
            </div>

            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Price</label>
                <input
                    class="form-control"
                    type="number"
                    name="price"
                    value="<?php echo $_SESSION['previous_price'] ?>"
                />
            </div>

            <div class="col-md-6">
                <label for="inputPassword4" class="form-label">Discount</label>
                <input
                    class="form-control"
                    type="number"
                    name="discount"
                    value="<?php echo $_SESSION['previous_discount'] ?>"
                />
            </div>

            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                <textarea class="form-control" rows="3" name="desc">
                    <?php echo $_SESSION['previous_desc'] ?>
                </textarea>
            </div>

            <div class="col-md-6">
                <label for="inputCity" class="form-label">No. of Items</label>
                <input
                    class="form-control"
                    type="number"
                    name="noofitem"
                    value="<?php echo $_SESSION['previous_no'] ?>"
                />
            </div>

            <div class="col-md-6">
                <label for="inputState" class="form-label">Category</label>
                <select
                    name="catag"
                    value="<?php echo $_SESSION['previous_catag'] ?>"
                    class="form-select"
          required="required"

                >
                <option value="toyota">Toyota</option>
                <option value="bmw">BMW</option>
                <option value="honda" selected>Honda</option>
                <option value="suzuki" selected>Suziki</option>
                <option value="mercedes" selected>Mercedes</option>
                </select>
            </div>

            <!-- Brand -->
            <div class="col-md-6">
                <label for="brand" class="form-label">Brand</label>
                <input
                    type="text"
                    name="brand"
                    class="form-control"
                    value="<?php echo $_SESSION['previous_brand'] ?>"
                />
            </div>

            <!-- Model -->
            <div class="col-md-6">
                <label for="model" class="form-label">Model</label>
                <input
                    type="text"
                    name="model"
                    class="form-control"
                    value="<?php echo $_SESSION['previous_model'] ?>"
                />
            </div>

            <!-- Year -->
            <div class="col-md-6">
                <label for="year" class="form-label">Year</label>
                <input
                    type="number"
                    name="year"
                    class="form-control"
                    value="<?php echo $_SESSION['previous_year'] ?>"
                />
            </div>

            <!-- Image -->
            <div class="col-12">
                <label for="inputAddress" class="form-label">Image</label>
                <input
                    type="file"
                    name="newimg"
                    class="form-control"
                    required="required"
                />
            </div>

            <div class="form-check">
                <input
                    class="form-check-input"
                    type="radio"
                    name="flexRadioDefault"
                    id="flexRadioDefault2"
                />
                <label class="form-check-label" for="flexRadioDefault2">
                    Available
                </label>
            </div>

            <div class="col-12">
                <button type="submit" name="update" class="btn btn-danger">Update</button>
            </div>
        </form>
    </div>
</div>

<?php
    if(isset($_POST['update'])){
        // Update the product details in the database
        include "includes/config.php";
        
        $stmt1 = $conn->prepare("UPDATE products
                 SET product_title = ?,
                     product_catag = ?,
                     product_price = ?,
                     discounted_price = ?,
                     product_desc = ?,
                     product_img = ?,
                     product_left = ?,
                     brand_name = ?,
                     model = ?,
                     year = ?
                 WHERE product_id = ?");
        $stmt1->bind_param(
            'ssssssssssi',
            $_POST['title'],
            $_POST['catag'],
            $_POST['price'],
            $_POST['discount'],
            $_POST['desc'],
            $_POST['newimg'],
            $_POST['noofitem'],
            $_POST['brand'],
            $_POST['model'],
            $_POST['year'],
            $product_id
        );
        $stmt1->execute();
        $stmt1->close();
        $conn->close();

        if (!headers_sent()) {
            header("Location: post.php?succesfullyUpdated");
        } else {
            echo '<script>window.location.href = "post.php?succesfullyUpdated";</script>';
        }
        exit;
    }
?>
