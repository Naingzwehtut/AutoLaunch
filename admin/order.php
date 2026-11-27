<?php 
    include_once('./includes/headerNav.php');
    include_once('./includes/restriction.php');
    if(!(isset($_SESSION['logged-in']))){
      if (!headers_sent()) { header("Location: login.php?unauthorizedAccess"); } else { echo "<script>window.location.href = \"login.php?unauthorizedAccess\";</script>"; }
      exit;
    }
?>

<h1>Orders</h1>
<hr>
<?php
  include "includes/config.php";
     
        /* define how much data to show in a page from the database */
        $limit = 4;
        if(isset($_GET['page'])){
          $page = max(1, (int) $_GET['page']);
          switch($page){
            case 1: $sn = 0; break;
            case 2: $sn = 4; break;
            case 3: $sn = 8; break;
            case 4: $sn = 12; break;
            case 5: $sn = 16; break;
            case 6: $sn = 20; break;
          }
        }else{
          $page = 1;
          switch($page){
            case 1: $sn = 0; break;
            case 2: $sn = 4; break;
            case 3: $sn = 8; break;
            case 4: $sn = 12; break;
            case 5: $sn = 16; break;
            case 6: $sn = 20; break;
          }
        }
        // define from which row to start extracting data from the database
        $offset = ($page - 1) * $limit;

        // SQL query to join orders with customers
        $sql = "SELECT orders.*, customer.customer_fname 
                FROM orders 
                JOIN customer ON orders.user_id = customer.customer_id 
                LIMIT {$offset}, {$limit}";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) { ?>
    
    <div class="table-cont">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">S.No</th>
      <th scope="col">Product Name</th>
      <th scope="col">Customer Name</th>
      <th scope="col">Quantity</th>
      <th scope="col">Total Price</th>
      <th scope="col">Order Date</th>
      <th scope="col">Edit</th>      
      <th scope="col">Delete</th>      
    </tr>
  </thead>
  <tbody class="table-group-divider">
<?php 
// output data of each row
while($row = $result->fetch_assoc()) {
    $sn = $sn + 1;
?>
    <tr>
      <th scope="row"><?php echo $sn ?></th>
      <td><?php echo $row["product_name"] ?></td>
      <td><?php echo $row["customer_fname"] ?></td>
      <td><?php echo $row["quantity"] ?></td>    
      <td scope="row"><?php echo "$" . $row["total_price"] ?></td>
      <td><?php echo $row["order_date"] ?></td>
      <td>
        <a class="fn_link" href="update-order.php?id=<?php echo $row["order_id"] ?>">
        <i class='fa fa-edit' style="color:red;"></i>
        </a>
      </td>          
      <td scope="row">
        <a class="fn_link" href="remove-order.php?id=<?php echo $row["order_id"] ?>">
          <i class='fa fa-trash' style="color:red;"></i>
        </a>
      </td>         
    </tr>

<?php }} else { echo "No orders found"; }
             $conn->close(); 
?>

</table>
</div>

<!-- Pagination -->
<?php
    include "includes/config.php"; 
    // Pagination button using PHP with active effects 
    $sql1 = "SELECT * FROM orders";
    $result1 = mysqli_query($conn, $sql1) or die("Query Failed.");

    if(mysqli_num_rows($result1) > 0) {
        $total_orders = mysqli_num_rows($result1);
        $total_page = ceil($total_orders / $limit);
?>
    <nav aria-label="..." style="margin-left: 10px;">
      <ul class="pagination pagination-sm">
        <?php 
            for($i = 1; $i <= $total_page; $i++) {
                // Add active class only for the current page
                $active = ($page == $i) ? "active" : "";
        ?>
        <li class="page-item <?php echo $active; ?>">
            <a class="page-link" 
               href="order.php?page=<?php echo $i; ?>" 
               style="<?php echo ($page == $i) ? 'color: white; background-color: red; border: 1px solid red;' : ''; ?> color:black;" >
                <?php echo $i; ?>
            </a>
        </li>
        <?php } ?>
      </ul>
    </nav>
<?php } ?>

