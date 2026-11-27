<?php
include_once('./includes/headerNav.php');
//this restriction will secure the pages path injection
if (!(isset($_SESSION['id']))) {
  if (!headers_sent()) {
    header("location:index.php?UnathorizedUser");
  } else {
    echo '<script>window.location.href = "index.php?UnathorizedUser";</script>';
  }
  exit;
}
$customer_id = (int) $_SESSION['id'];
$stmt8 = $conn->prepare("SELECT * FROM customer WHERE customer_id = ?");
$stmt8->bind_param('i', $customer_id);
$stmt8->execute();
$result8 = $stmt8->get_result();
$row8 = $result8->fetch_assoc();
$_SESSION['customer_name'] = $row8['customer_fname'];
$_SESSION['customer_email'] = $row8['customer_email'];
$_SESSION['customer_phone'] = $row8['customer_phone'];
$_SESSION['customer_address'] = $row8['customer_address'];
// $conn->close();
// SQL to get the products ordered by the user
$sql_orders = "SELECT 
o.order_id, 
o.product_name, 
o.order_date, 
o.quantity, 
o.total_price
FROM 
orders o
JOIN 
products p ON o.product_name = p.product_title
WHERE
o.user_id = ?
ORDER BY
o.order_date DESC;";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param('i', $customer_id);
$stmt_orders->execute();
$orders_result = $stmt_orders->get_result();
$conn->close();
?>

<head>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
    integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
    crossorigin="anonymous" />
  <title>Profile</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    .card-container {
      margin-top: 25px;
      background: #f9f9f9;
      width: 100%;
      padding: 50px;
      border-radius: 16px;
      border: 1px solid #a3a3a3;
    }

    .edit-container {
      border: none;
      height: 40%;
      color: rgb(32, 69, 32);
      display: flex;
      /* align-items:center; */
      justify-content: center;
    }

    #edit {
      margin-left: 5%;
      background: aliceblue;
      height: 200px;
      width: 25%;
      overflow: hidden;
    }

    h1 {
      text-align: center;
      text-transform: uppercase;
    }

    #role {
      color: orange;
    }

    h4 {
      text-decoration: underline;
      color: dark;
    }

    h4 a {
      text-alignment: center;
      color: blue
    }

    #admin {
      text-decoration: none;
      font-weight: bold;
    }

    .profile_edit {
      display: none;
    }

    .address_edit {
      display: none;
    }

    .contact_edit {
      display: none;
    }

    .show {
      display: inline;
    }

    @media (max-width: 500px) {
      .edit-container {
        width: 100%;
        border: none;
        color: rgb(32, 69, 32);
        text-align: center;
        flex-direction: column;
      }

      #edit {
        height: 100%;
        margin-bottom: 5%;
        background: aliceblue;
        width: 85%;
      }

      marquee {
        width: 40%;
      }
    }
  </style>
</head>
<header>
  <!-- top head action, search etc in php -->
  <!-- inc/topheadactions.php -->
  <?php require_once './includes/topheadactions.php'; ?>
  <!-- desktop navigation -->
  <!-- inc/desktopnav.php -->
  <?php require_once './includes/desktopnav.php' ?>
  <!-- mobile nav in php -->
  <!-- inc/mobilenav.php -->
  <?php require_once './includes/mobilenav.php'; ?>

</header>
<hr>

<h1>
  Hello,
  <span id="role">
    <?php echo ($_SESSION['customer_role'] == 'admin') ? 'Admin' : $_SESSION['customer_name']; ?>
  </span>
  welcome to your profile
</h1>
<h1>Manage Your Account</h1>


<!-- profile setup -->
<div class="container text-center card-container">
  <div class="row" style="gap: 25px">
    <div class="col d-flex justify-content-center">
      <!-- Card Start -->
      <div class="card" style="width: 18rem">
        <div class="card-body">
          <h5 class="card-title">PROFILE</h5>

          <!-- user edit button -->
          <div style="" class="col">
            <a class="btn btn-danger" href="#/profile/edit" id="edit_link1">Edit</a>
          </div>

          <!-- user edit -->
          <div class="profile_edit">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?> " method="post">
              <br />
              <br />
              <div class="row mb-3">
                <!-- <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label> -->
                <div class="col-sm-12">
                  <input
                    type="text"
                    name="name"
                    id=""
                    class="form-control"
                    placeholder="New Name..." />
                </div>
              </div>
              <div class="row mb-3">
                <!-- <label for="inputPassword3" class="col-sm-2 col-form-label"
          >Password</label
        > -->
                <div class="col-sm-12">
                  <input
                    type="email"
                    name="email"
                    id=""
                    class="form-control"
                    placeholder="New Eamil..." />
                </div>

                <!-- Save button -->
                <br />
                <br />
                <div
                  style="float: left"
                  class="col">
                  <button
                    type="submit"
                    name="save"
                    class="btn btn-danger">
                    Save
                  </button>
                </div>
              </div>
            </form>
          </div>
          <!-- end user edit -->

          <p class="card-text">
            <?php echo $_SESSION['customer_name'] . " " . "(" . $_SESSION['customer_role'] . ")"  ?>
          </p>
          <p class="card-text">
            <?php echo $_SESSION['customer_email']  ?>
          </p>
          <?php
          if ($_SESSION['customer_role'] == 'admin') {
          ?>
            <a
              id='admin'
              href='admin/login.php'
              class="btn btn-danger">
              Visit Admin Panel
            </a>

          <?php }     ?>
        </div>
      </div>
      <!-- Card End -->
    </div>

    <!-- New Col -->
    <div class="col d-flex justify-content-center">
      <!-- Card Start -->
      <div class="card" style="width: 18rem">
        <div class="card-body">
          <h5 class="card-title">Address Book</h5>
          <a
            href="#/address/edit"
            id="edit_link2"
            class="btn btn-danger">
            Edit
          </a>

          <!-- adress book form -->
          <!-- user edit -->
          <div class="address_edit ">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?> " method="post">
              <br />
              <br />
              <div class="row mb-3">
                <!-- <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label> -->
                <div class="col-sm-12">
                  <input
                    type="text"
                    name="address"
                    id=""
                    class="form-control"
                    placeholder="New Address..." />
                </div>
              </div>
              <div class="row mb-3">
                <!-- Save button -->
                <br />
                <br />
                <div style="float: left" class="col">
                  <button
                    type="submit"
                    name="save"
                    class="btn btn-danger">
                    Save
                  </button>
                </div>
              </div>
            </form>
          </div>
          <!-- end of address book form -->
          <p class="card-text">
            <?php echo $_SESSION['customer_address']  ?>
          </p>
        </div>
      </div>
      <!-- Card End -->
    </div>

    <!-- New Col -->
    <div class="col d-flex justify-content-center">
      <!-- Card Start -->
      <div class="card" style="width: 18rem">
        <div class="card-body">
          <h5 class="card-title">Contact Book</h5>
          <a
            href="#/contact/edit"
            id="edit_link3"
            class="btn btn-danger">
            Edit
          </a>

          <!-- adress book form -->
          <!-- user edit -->
          <div class="contact_edit ">

            <form action="<?php echo $_SERVER['PHP_SELF']; ?> " method="post">
              <br />
              <br />
              <div class="row mb-3">
                <!-- <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label> -->
                <div class="col-sm-12">
                  <input
                    type="number"
                    name="number"
                    id=""
                    class="form-control"
                    placeholder="New Number..." />
                </div>
              </div>
              <div class="row mb-3">
                <!-- Save button -->
                <br />
                <br />
                <div style="float: left" class="col">
                  <button
                    type="submit"
                    name="save"
                    class="btn btn-danger">
                    Save
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- end of address book form -->
          <p class="card-text">
            <?php echo $_SESSION['customer_phone']  ?>
          </p>
        </div>
        <!-- Card End -->
      </div>
      <!-- Col End -->

    </div>
  </div>
</div>



<?php
//for edit backend users data php and mysql
if (isset($_POST['save'])) {

  if (!empty($_POST['name']) and !empty($_POST['email'])) {
    include "includes/config.php";
    $stmt6 = $conn->prepare("UPDATE customer SET customer_fname = ?, customer_email = ? WHERE customer_id = ?");
    $stmt6->bind_param('ssi', $_POST['name'], $_POST['email'], $customer_id);
    $stmt6->execute();
    $conn->close();
    echo "success";
  }
  if (!empty($_POST['address'])) {
    include "includes/config.php";
    $stmt6 = $conn->prepare("UPDATE customer SET customer_address = ? WHERE customer_id = ?");
    $stmt6->bind_param('si', $_POST['address'], $customer_id);
    $stmt6->execute();

    $conn->close();
    echo "success";
  }
  if (!empty($_POST['number'])) {
    include "includes/config.php";
    $stmt6 = $conn->prepare("UPDATE customer SET customer_phone = ? WHERE customer_id = ?");
    $stmt6->bind_param('si', $_POST['number'], $customer_id);
    $stmt6->execute();

    $conn->close();
    echo "success";
  }
}
?>
<br>
<!-- Orders Card -->
<div class="col d-flex justify-content-center">
  <div class="card" style="width: 70%">
    <div class="card-body">
      <h5 class="card-title">Your Orders</h5>

      <?php if ($orders_result->num_rows > 0): ?>
        <table class="table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Total Price</th>
              <th>Order Date</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($order = $orders_result->fetch_assoc()): ?>
              <tr>
                <td><?php echo $order['product_name']; ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td><?php echo "$" . $order['total_price']; ?></td>
                <td><?php echo date("F j, Y", strtotime($order['order_date'])); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>You have no orders yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
</div>
</div>




<?php
include_once('./includes/footer.php')
?>
<script src="./js/jquery.js" type="text/javascript"></script>
<script src="./js/bootstrap.min.js" type="text/javascript"></script>
<script src="./js/edit.js"></script>