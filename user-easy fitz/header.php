<?php
session_start();
ob_start();
include_once("db_connect.php");
// include_once("mailer.php");
// date_default_timezone_set('Asia/Kolkata');
// $current_time = date("Y-m-d H:i:s");
// // $delete_query = "DELETE FROM password_token WHERE expires_at < '$current_time'";
// // $con->query($delete_query);
// $q = "UPDATE password_token 
// SET otp_attempts = 0 
// WHERE TIMESTAMPDIFF(HOUR, last_resend, NOW()) >= 24";
// $con->query($q);
// $remove_otp = "update password_token set otp=NULL WHERE expires_at < '$current_time'";
// $con->query($remove_otp);

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>Easy Fitz Casual Store</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="bootstrap.min.css">
  <script src="bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/jquery-3.7.1.min.js"></script>
<link href="css/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.css" integrity="sha512-ywmPbuxGS4cJ7GxwCX+bCJweeext047ZYU2HP52WWKbpJnF4/Zzfr2Bo19J4CWPXZmleVusQ9d//RB5bq0RP7w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/bootstrap-icons.svg">
<script src="js/additional-methods.js"></script>
<script src="js/additional-methods.min.js"></script>
<script src="js/jquery.validate.js"></script>
<script src="js/validation.js"></script>


  <script src="js/scripts.js"></script>
  <style>
    body {
    font-family: Arial, sans-serif;
 
  }
  

  .nav-item:hover > .nav-link {
    color: rgb(0, 0, 0);
  }

  .dropdown-menu:hover {
    color: rgb(0, 0, 0);
  }

  .nav-item.dropdown:hover .dropdown-menu {
display: block;
}

.dropdown-menu.dropdown-item {
color: rgb(0, 0, 0);
}
.dropdown-menu {
margin-top: 0; /* Removes the default margin */
transition: all 0.3s ease;
}

  .sticky-header {
    position: sticky;
    top: 0;
    z-index: 1020;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .carousel-inner img {
    width: 100%;
    height: 100vh;
    object-fit: cover;
  }

  @media (max-width: 768px) {
    .carousel-inner img {
      height: 50vh;
    }
  }
  .error{
    color: red;
   
  }

   
  </style>
</head>
<body>
<nav class="navbar navbar-expand-sm navbar-secondary bg-light sticky-header">
  <div class="container-fluid">
    <a class="navbar-brand text-center" href="#">
      <u class=""><b class="text-danger h3" style="text-shadow: 2px 2px 8px rgb(243, 1, 1);">Easy</b> <b class="logo h3" style="text-shadow: 2px 2px 8px rgb(0, 0, 0);">Fitz</b></u>
      <p class="h6 text-info" style="font-family: 'Comic Sans MS', cursive, sans-serif; font-weight: 400;">Casual Store</p>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Shop</a>
             <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                 <li><a class="dropdown-item" href="shop-All.php">All</a></li>
                 <li><a class="dropdown-item" href="shop-man.php">Man</a></li>
                 <li><a class="dropdown-item" href="shop-women.php">Women</a></li>
                 <li><a class="dropdown-item" href="shop-kids.php">Kids</a></li>
             </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact Us</a>
        </li>
      </ul>

      <!-- Right-aligned search bar and account/cart links -->
      <form class="d-flex ms-auto">
        <input class="form-control me-2" type="search" placeholder="Search">
        <button class="btn btn-light fw-bold hover-effect" type="submit"><i class="fa-solid fa-magnifying-glass fa-bounce" style="color: #090024;"></i></button>
        
        
      </form>
      <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-user rounded-circle"></i>Surya</a>
          <ul class="dropdown-menu" aria-labelledby="accountDropdown">
                    <li><a class="dropdown-item" href="edit-profile.php"><i class="bi bi-people"></i>  Edit profile</a></li>
                    <li><a class="dropdown-item" href="c-password.php"><i class="bi bi-people"></i> change password</a></li>

                    <li><a class="dropdown-item" href="my_order.php"><i class="bi bi-box"></i>My Orders</a></li>
                    <hr>
                    <li><a class="dropdown-item" href="index.php"><i class="bi bi-door-open-fill"></i>  Logout</a></li>
                   
                </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping" style="color:rgb(0, 0, 0);"></i> Cart</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="wishlist.php"><i class="fa-solid fa-heart" style="color: #f00000;"></i> Wishlist</a>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
