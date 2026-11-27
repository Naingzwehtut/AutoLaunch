<?php 
include_once('./includes/headerNav.php'); 
include_once('./dbsource.php');  

// Start the session
session_start();

if (isset($_POST['place_order']) && !isset($_SESSION['id'])) {
    header("Location: login.php");
    exit; 
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete item
    if (isset($_POST['delete_item'])) {
        $deleteKey = $_POST['delete_item'];
        if (isset($_SESSION['mycart'][$deleteKey])) {
            unset($_SESSION['mycart'][$deleteKey]);
        }
    }

    // Increase quantity
    if (isset($_POST['increase_qty'])) {
        $increaseKey = $_POST['increase_qty'];
        if (isset($_SESSION['mycart'][$increaseKey])) {
            $_SESSION['mycart'][$increaseKey]['product_qty'] += 1;
        }
    }

    // Decrease quantity
    if (isset($_POST['decrease_qty'])) {
        $decreaseKey = $_POST['decrease_qty'];
        if (isset($_SESSION['mycart'][$decreaseKey]) && $_SESSION['mycart'][$decreaseKey]['product_qty'] > 1) {
            $_SESSION['mycart'][$decreaseKey]['product_qty'] -= 1;
        }
    }
     // Handle placing the order
  if (isset($_POST['place_order'])) {
    if (isset($_SESSION['mycart']) && !empty($_SESSION['mycart'])) {
      // Check if the user is logged in
      if (isset($_SESSION['id'])) {
        $userId = $_SESSION['id']; // Use the logged-in user's ID

        foreach ($_SESSION['mycart'] as $key => $value) {
          $productName = $value['name'];
          $productPrice = $value['price'];
          $quantity = $value['product_qty'];
          $totalPrice = $productPrice * $quantity;

          // Insert query
          $stmt = $conn->prepare("INSERT INTO orders (product_name, product_price, quantity, total_price, user_id)
                  VALUES (?, ?, ?, ?, ?)");
          $stmt->bind_param('ssssi', $productName, $productPrice, $quantity, $totalPrice, $userId);

          if ($stmt->execute()) {
            // Successfully inserted into the orders table
            echo "<script>
                    alert('Order placed successfully!');
                    window.location.href = 'profile.php';
                  </script>";
          } else {
            echo "Error placing order: " . mysqli_error($conn);
          }
        }

        // Clear the cart after placing the order
        unset($_SESSION['mycart']);
      } else {
        echo "You must be logged in to place an order.";
      }
    }
  }
}
?>

<div class="overlay" data-overlay></div>

<header>
  <?php require_once './includes/topheadactions.php'; ?>
  <?php require_once './includes/desktopnav.php'; ?>
  <?php require_once './includes/mobilenav.php'; ?>

  <style>
    :root {
      --main-maroon: #CE5959;
      --deep-maroon: #89375F;
    }

    td, th {
      text-align: center;
    }

    td img {
      margin-left: auto;
      margin-right: auto;
    }

    .quantity-controls {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 5px;
    }

    .quantity-controls button {
      padding: 5px 10px;
      background-color: var(--main-maroon);
      color: #fff;
      border: none;
      cursor: pointer;
      border-radius: 4px;
      font-size: 16px;
    }

    .quantity-controls button:hover {
      background-color: var(--deep-maroon);
    }

    .child-register-btn {
      margin-top: 20px;
      width: 70%;
      margin-left: auto;
      margin-right: auto;
    }

    .child-register-btn p{
      width: 200px;
      height: 60px;
      background-color: gray;
      box-shadow: 0px 0px 4pxrgb(173, 169, 169);
      line-height: 60px;
      color: #FFFFFF;
      border-radius: 8px;
      text-align: center;
      cursor: pointer;
      font-size: 19px;
      font-weight: 600;
    }

    .total-price {
      font-size: 20px;
      font-weight: bold;
      color: var(--deep-maroon);
      margin-top: 20px;
      text-align: center;
    }

    @media screen and (max-width: 794px) {
      .child-register-btn {
        margin-top: 30px;
      }

      .child-register-btn p {
        width: 100%;
      }
    }
  </style>
</header>

<main>
  <div class="product-container">
    <div class="container">
      <table>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Action</th>
        </tr>
        <?php
        $totalPrice = 0; // Initialize total price

        if (isset($_SESSION['mycart']) && !empty($_SESSION['mycart'])) {
          foreach ($_SESSION['mycart'] as $key => $value) {
            // Calculate the total price for each item (price * quantity)
            $itemTotal = $value['price'] * $value['product_qty'];
            $totalPrice += $itemTotal; // Add to the total cart price
        ?>
            <tr>
              <td>
                <img class="cart-product-image" src="./admin/upload/<?php echo $value['product_img']; ?>" alt="">
              </td>
              <td><?php echo $value['name']; ?></td>
              <td><?php echo "$" . $value['price']; ?></td>
              <td>
                <div class="quantity-controls">
                  <form method="POST" action="cart.php" style="display: inline;">
                    <button type="submit" name="decrease_qty" value="<?php echo $key; ?>">-</button>
                  </form>
                  <?php echo $value['product_qty']; ?>
                  <form method="POST" action="cart.php" style="display: inline;">
                    <button type="submit" name="increase_qty" value="<?php echo $key; ?>">+</button>
                  </form>
                </div>
              </td>
              <td>
                <form method="POST" action="cart.php" style="display: inline;">
                  <button type="submit" name="delete_item" value="<?php echo $key; ?>" class="delete-icon">❌</button>
                </form>
              </td>
            </tr>
          <?php
          }
        } else {
          ?>
          <tr>
            <td colspan='5'>No item available in cart</td>
          </tr>
        <?php
        }
        ?>
      </table>
    </div>
  </div>

  <?php
  if (isset($_SESSION['mycart']) && !empty($_SESSION['mycart'])) {
  ?>
    <!-- Total Price Section -->
    <div class="total-price">
      Total Price: $<?php echo number_format($totalPrice, 2); ?>
    </div>

    <!-- Checkout Button -->
    <form method="POST" action="">
      <div class="child-register-btn">
        <button type="submit" name="place_order">
          Proceed To Order
        </button>
      </div>
    </form>
  <?php
  } else {
    echo '<div class="total-price">Please add items to your cart before proceeding to checkout.</div>';
  }
  ?>
</main>
<?php require_once './includes/footer.php'; ?>
