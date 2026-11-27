<?php 
  include_once('./includes/headerNav.php');
?>



<div class="overlay" data-overlay></div>


<header>
  
  <?php require_once './includes/topheadactions.php'; ?>
  <?php require_once './includes/desktopnav.php' ?>
 <?php require_once './includes/mobilenav.php'; ?>
</header>
<main>

  <div class="product-container">
    <div class="container">

      <?php require_once './includes/categorysidebar.php' ?>
   

      <div class="product-box">
        
        <div class="product-main">

        
          <div class="about-us">
            <div class="about-us-section">
         
              <div class="about-us-content">
                <div class="about-us-text">
                  <h1 id="about-title" style="text-align: center;">About Us!</h1>
                  <br>
                  <h2 style="text-align: center;">
                  Welcome To <span id="about-title"><?php echo $_SESSION['web-name'];?></span>
                  </h2>
                  <p>
                    <strong id="about-title"> <?php echo $_SESSION['web-name']; ?></strong> is a Professional eCommerce Platform. Here we will provide you only interesting content, which you will like very much. We're dedicated to providing you the best of eCommerce, with a focus on dependability and Online Selling. We're working to turn our passion for eCommerce into a booming online website. We hope you enjoy our eCommerce as much as we enjoy offering them to you.
                  </p>
                  <p style="font-weight: bold; text-align: center;">
                    Thanks For Visiting To <strong id="about-title"> <?php echo $_SESSION['web-name']; ?></strong>
                    <br>
                    <br>
                    <span style="font-size: 16px; font-weight: bold; text-align: center;">
                      Have a nice day!
                    </span>
                  </p>
                </div>
              </div>
            </div>
          </div>
      


        </div>
      </div>
    </div>
  </div>



</main>

<?php require_once './includes/footer.php'; ?>