<?php
include('header.php');
?>

<link href="css/tailwind.min.css" rel="stylesheet">


<h1 class="text-center font-weight-bold p-6 mt-6" style="text-shadow: 2px 2px 8px rgb(0, 0, 0); font-size: 40PX;">My Orders</h1>

<div class="container my-5 border rounded shadow-sm bg-light mt-8 p-6 text-center">
    <h1 style="text-shadow: 2px 2px 8px rgba(63, 63, 63, 0.33); font-size: 20PX;">please login the page</h1><br>
    <br>
    <a href="login.php" class="btn btn-dark mb-2 text-light fw-bold  mt-3 hover-effect">Login</a>
</div>

<div class="container-fluid mt-8 p-6">
  <div class="row text-center">
    <div class="col-12 col-md-4 mb-4">
      <div class="d-flex flex-column align-items-center">
        <img src="Images/icon image/17145954.png" alt="icon" width="130px" height="60px">
        <h6 class="mt-3">EASY EXCHANGE</h6>
      </div>
    </div>
    <div class="col-12 col-md-4 mb-4">
      <div class="d-flex flex-column align-items-center">
        <img src="Images/icon image/10247158.png" alt="icon" width="130px" height="60px">
        <h6 class="mt-3">100% HANDPICKED</h6>
      </div>
    </div>
    <div class="col-12 col-md-4 mb-4">
      <div class="d-flex flex-column align-items-center">
        <img src="Images/icon image/8867287.png" alt="icon" width="130px" height="60px">
        <h6 class="mt-3">ASSURED QUALITY</h6>
      </div>
    </div>
  </div>
</div>



<?php
  include('footer.php');

  ?>











<div class="container d-flex">
        <!-- Contact Form -->
        <div class="container border rounded shadow-sm bg-light mt-5 p-5 my-5">
        <h1 class="text-center font-weight-bold p-6 mt-6" style="text-shadow: 2px 2px 8px rgb(0, 0, 0); font-size: 40px;"><u>Login</u></h1>
            <form id="loginForm" action="submit_form.php" method="POST" class="needs-validation" enctype="multipart/form-data">
                <!-- Name Field -->
                <div class="mb-3 mt-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" class="form-control border-2 border-dark" id="name" name="name" placeholder="Enter your Name">
                </div>

                <!-- Email Field -->
                <div class="mb-3 mt-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control border-2 border-dark" id="email" name="email" placeholder="Enter your Email">
                </div>

                 <!-- Phone Field -->
                 <div class="mb-3 mt-3">
                    <label for="number" class="form-label">Mobile Number:</label>
                    <input type="number" class="form-control border-2 border-dark" id="number" name="number" placeholder="Enter your mobile number">
                </div>


                <!-- Submit Button -->
               <a href="user-easy fitz/index.php"> <button type="submit" id="submit-btn" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect">Submit</button></a>
            </form>
        </div>

       
    </div>