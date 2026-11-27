<?php
      $total_cart_items = 0;
     if(isset($_SESSION['mycart']))
     {
      $total_cart_items = count($_SESSION['mycart']);
     }
    

     ?>
 
 <!-- mobile bottom navigation -->
      <div class="mobile-bottom-navigation">
        <button class="action-btn" data-mobile-menu-open-btn>
          <ion-icon name="menu-outline"></ion-icon>
        </button>

        <button class="action-btn">
          <a href="./cart.php">
            <ion-icon name="bag-handle-outline"></ion-icon>
          </a>

          <span class="count">
            <?php
            echo $total_cart_items;

            ?>
          </span>
        </button>

        <!-- Logout button -->
    <?php if( isset( $_SESSION['id'])) { ?>

<button id="lg-btn" class="action-btn">
  <a   href="logout.php"  id="a" role="button" >
    <ion-icon name="log-out-outline"></ion-icon>
  </a>
</button> 

<!-- TODO: This script doesnot execute: Work o this, Directly logout user -->
<script src="./js/logout.js"></script>

<?php } else { ?>
<!-- Login Button -->
<button class="action-btn">
  <a href="./login.php"  id="a">
    <ion-icon name="person-outline"></ion-icon>
  </a>
</button>

<?php } ?>


        <button class="action-btn">
          <a href="./index.php">
            <ion-icon name="home-outline"></ion-icon>
          </a>
        </button>

        <button class="action-btn" data-mobile-menu-open-btn>
          <ion-icon name="grid-outline"></ion-icon>
        </button>
      </div>

      <nav class="mobile-navigation-menu has-scrollbar" data-mobile-menu>
        <div class="menu-top">
          <h2 class="menu-title">Menu</h2>

          <button class="menu-close-btn" data-mobile-menu-close-btn>
            <ion-icon name="close-outline"></ion-icon>
          </button>
        </div>
        <ul class="mobile-menu-category-list">

        <!-- profile -->
        <?php if(isset($_SESSION['id'])) { ?>

<li class="menu-category" style="opacity:1">
  <a href="profile.php?id=<?php echo (isset( $_SESSION['customer_name']))? $_SESSION['id']: 'unknown';?>" class="menu-title">
    Profile
  </a>
</li>

<!-- if not logged in reduce opacity  -->
<?php } else { ?>

<li class="menu-category" style="opacity:0.5">
  <a style="cursor: not-allowed;" href="#?loginfirst" class="menu-title">
    Profile(Signin Plz)
  </a>
</li>

<?php } ?> 

<!-- Visit Admin Panel After Login -->
<?php  if(isset($_SESSION['logged-in'])){?>
<li class="menu-category">
  <a href="admin/post.php" class="menu-title">
    Admin Panel
  </a>
</li> 
<?php } ?>
        <!-- endprofile -->

          <li class="menu-category">
            <a href="./index.php" class="menu-title">Home</a>
          </li>

          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn style="height:50px">
              <p class="menu-title"><a href="./category.php?category=<?php echo "toyota"; ?>" class="menu-title">Toyota</a></p>

              <div>
            
              </div>
            </button>
          </li>

          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn style="height:50px">
              <p class="menu-title"><a href="./category.php?category=<?php echo "bmw"; ?>" class="menu-title">Bmw</a></p>

              <div>
              
              </div>
            </button>

          </li>
          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn style="height:50px">
              <p class="menu-title"><a href="./category.php?category=<?php echo "honda"; ?>" class="menu-title">Honda</a></p>

              <div>
              
              </div>
            </button>

          </li>
          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn style="height:50px">
              <p class="menu-title"><a href="./category.php?category=<?php echo "suzuki"; ?>" class="menu-title">Suzuki</a></p>

              <div>
              
              </div>
            </button>

          </li>
          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn style="height:50px">
              <p class="menu-title"><a href="./category.php?category=<?php echo "mercedes"; ?>" class="menu-title">Mercedes</a></p>

              <div>
              
              </div>
            </button>

          </li>
          
          


          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn>
              <p class="menu-title"><a href="contact.php" class="menu-title">Contact</a></p>

              <div>
         
              </div>
            </button>

          </li>
          <li class="menu-category">
            <button class="accordion-menu" data-accordion-btn>
              <p class="menu-title"><a href="about.php" class="menu-title">About</a></p>

              <div>
        
              </div>
            </button>

          </li>



        </ul>

        <div class="menu-bottom">
          <ul class="menu-category-list">
            <li class="menu-category">
              <button class="accordion-menu" data-accordion-btn>
                <p class="menu-title">Language</p>

                <ion-icon name="caret-back-outline" class="caret-back"></ion-icon>
              </button>

              <ul class="submenu-category-list" data-accordion>
                <li class="submenu-category">
                  <a href="#" class="submenu-title">English</a>
                </li>

    
              </ul>
            </li>

            <li class="menu-category">
              <button class="accordion-menu" data-accordion-btn>
                <p class="menu-title">Currency</p>
                <ion-icon name="caret-back-outline" class="caret-back"></ion-icon>
              </button>

              <ul class="submenu-category-list" data-accordion>
                <li class="submenu-category">
                  <a href="#" class="submenu-title">USD &dollar;</a>
                </li>

        
              </ul>
            </li>
          </ul>

          <ul class="menu-social-container">
            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-facebook"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-twitter"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-instagram"></ion-icon>
              </a>
            </li>

            <li>
              <a href="#" class="social-link">
                <ion-icon name="logo-linkedin"></ion-icon>
              </a>
            </li>
          </ul>
        </div>
      </nav>