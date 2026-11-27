<?php  
session_start();
include_once 'includes/config.php';
// All functions
require_once 'functions/functions.php';

// Fetch website settings and store them in session
$sql5 = "SELECT * FROM settings;";
$result5 = $conn->query($sql5);
if ($result5->num_rows > 0) {
    $row5 = $result5->fetch_assoc();
    $_SESSION['web-name'] = $row5['website_name'];
    $_SESSION['web-img'] = $row5['website_logo'];
    $_SESSION['web-footer'] = $row5['website_footer'];
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
      crossorigin="anonymous"
    />
    <title>Login (USER)</title>
    <style>
      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }
      body {
        display: flex;
        flex-direction: column;
        height: 100vh;
        justify-content: center;
        align-items: center;
      }
      form {
        border: 1px solid red;
        width: 400px;
        padding: 25px;
        border-radius: 10px;
      }
      .logo-box {
        padding: 10px;
        display: flex;
        justify-content: center;
        flex-direction: column;
        align-items: center;
      }
      #signup-btn {
        text-decoration: none;
        color: white;
      }
    </style>
  </head>
  <body>
    <?php 
    // If user is already logged in, redirect to profile
    if (isset($_SESSION['id'])) {
        header("Location: profile.php?id=" . $_SESSION['id']);
        exit;
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
      <div class="logo-box">
        <img
          src="admin/upload/<?php echo htmlspecialchars($_SESSION['web-img']); ?>"
          alt="logo"
          width="200px"
        />
      </div>
      <div class="row mb-3">
        <div class="col-sm-12">
          <input
            id="inputEmail"
            name="email"
            type="email"
            class="form-control"
            placeholder="Email"
            required
          />
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-sm-12">
          <input
            id="inputPassword"
            name="pwd"
            type="password"
            class="form-control"
            placeholder="Password"
            required
          />
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-10">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="gridCheck1" />
            <label class="form-check-label" for="gridCheck1">
              Remember Me
            </label>
          </div>
        </div>
      </div>
      <div style="float: right">
        <a href="./signup.php" class="btn btn-danger" id="signup-btn">Sign up</a>
        <button type="submit" class="btn btn-danger" name="login">Sign in</button>
      </div>
    </form>

    <?php
    if (isset($_POST['login'])) {
        // Sanitize user inputs
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['pwd']);

        // Check if email exists in the database
        $sql = "SELECT * FROM customer WHERE customer_email='{$email}' LIMIT 1;";
        $result = $conn->query($sql);

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // Use password_verify for hashed passwords
            if ($password === $row['customer_pwd']) { // Replace with password_verify($password, $row['customer_pwd']) if using hashed passwords
                // Create session variables for user
                $_SESSION['id'] = $row['customer_id'];
                $_SESSION['customer_role'] = $row['customer_role'];

                // Redirect to profile
                header("Location: profile.php?id=" . $_SESSION['id']);
                exit;
            } else {
                echo "<h4 id='error_login' class='text-danger text-center'>Incorrect password</h4>";
            }
        } else {
            echo "<h4 id='error_login' class='text-danger text-center'>Email not found. Please sign up first.</h4>";
        }
    }
    ?>
  </body>
</html>
