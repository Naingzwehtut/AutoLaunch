<style>
  .menu-category {
  position: relative;
}

.menu-category .dropdown-menu {
  display: none;
  position: absolute;
  background: white;
  list-style: none;
  padding: 0;
  margin: 0;
  border: 1px solid #ddd;
  min-width: 150px;
  z-index: 1000;
}

.menu-category:hover .dropdown-menu {
  display: block;
}

.dropdown-menu li {
  padding: 10px 20px;
}

.dropdown-menu li a {
  color: black;
  text-decoration: none;
}

.dropdown-menu li a:hover {
  background-color: #f0f0f0;
}

</style>
<!-- desktop navigation -->
<nav class="desktop-navigation-menu">
  <div class="container">
    <ul class="desktop-menu-category-list">

      <li class="menu-category">
        <a href="index.php?id=<?php echo (isset( $_SESSION['customer_name']))? $_SESSION['id']: 'unknown';?>" class="menu-title">
          Home
        </a>
      </li>

      <!-- <li class="menu-category">
        <a href="./category.php?category=<?php echo "toyota"; ?>" class="menu-title">Toyota</a>
      </li>

      <li class="menu-category">
        <a href="./category.php?category=<?php echo "bmw"; ?>" class="menu-title">Bmw</a>
      </li> -->
        <!-- Dropdown Menu for Products -->
        <li class="menu-category dropdown">
        <a href="#" class="menu-title dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          Products
        </a>
        <ul class="dropdown-menu">
          <li>
            <a class="dropdown-item" href="./category.php?category=toyota">Toyota</a>
          </li>
          <li>
            <a class="dropdown-item" href="./category.php?category=bmw">BMW</a>
          </li>
          <li>
            <a class="dropdown-item" href="./category.php?category=honda">Honda</a>
          </li>
          <li>
            <a class="dropdown-item" href="./category.php?category=suzuki">Suzuki</a>
          </li>
          <li>
            <a class="dropdown-item" href="./category.php?category=mercedes">Mercedes</a>
          </li>
        </ul>
      </li>
     

      <li class="menu-category">
        <a href="contact.php?id=<?php echo (isset( $_SESSION['customer_name']))? $_SESSION['id']: 'unknown';?>" class="menu-title">
          Contact
        </a>
      </li>



      <li class="menu-category">
        <a href="about.php?id=<?php echo (isset( $_SESSION['customer_name']))? $_SESSION['id']: 'unknown';?>" class="menu-title">About</a>
      </li>

      <!-- Prfile Link Setup -->
      <!-- if logged in -->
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
      
      

    </ul>
  </div>
</nav>