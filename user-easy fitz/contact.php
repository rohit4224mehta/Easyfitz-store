<?php
include('header.php');
?>

<link href="css/tailwind.min.css" rel="stylesheet">

<h1 class="text-center font-weight-bold p-6 mt-6" style="text-shadow: 2px 2px 8px rgb(0, 0, 0); font-size: 40PX;">      Contact Us</h1>
<p class="lead text-center" style="text-shadow: 2px 2px 8px rgb(51, 51, 51);">
                We'd love to hear from you! Whether you have a question about our services, need assistance, or just want to share feedback, our team is here to help. Please fill out the form below, and we'll get back to you as soon as possible.
</p>
<div class="container d-flex">
        <!-- Contact Form -->
        <div class="container border rounded shadow-sm bg-light mt-5 p-5 my-5">
            <form id="form" action="submit_form.php" method="POST" class="needs-validation" enctype="multipart/form-data">
                <!-- Name Field -->
                <div class="mb-3 mt-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" class="form-control border-2 border-dark" id="name" name="name" placeholder="Enter your Name" data-validation="required alpha min max" data-min="3" data-max="25">
                    <div class="error" id="nameError"></div>
                </div>

                <!-- Email Field -->
                <div class="mb-3 mt-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control border-2 border-dark" id="email" name="email" placeholder="Enter your Email" data-validation="required email">
                    <div class="error" id="emailError"></div>
                </div>

                        <!-- subject field -->
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control border-2 border-dark" id="subject" name="subject" placeholder="Subject" name="subject" data-validation="required">
                            <div class="error" id="subjectError"></div>
                        </div>

                <!-- Message Field -->
                <div class="mb-3 mt-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control border-2 border-dark" id="message" name="message" rows="5" placeholder="Enter some words" data-validation="required"></textarea>
                    <div class="error" id="messageError"></div>
                       
                </div>

                <!-- Submit Button -->
                <button type="submit" id="contact_btn" name="contact_btn" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect">Send Message</button>
            </form>
        </div>

        <!-- Social Media Section -->
        <div class="container border rounded shadow-sm bg-light mt-5 p-5 my-5">
        <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-6">
                    <h5 class="card-title fw-bold">Address:</h5>
                    <p><i class="bi bi-geo-alt-fill"></i> Easy Fitz Casual Store , Bus Station Road, Rajkot-360005,Gujrat</p>
                    <br>


                    <h5 class="card-title fw-bold ">Phone Number:</h5>
                    <p><i class="bi bi-telephone-fill"></i> +917464059831 <br> <i class="bi bi-telephone-fill"></i> +918320929029</p>

                    
                </div>
                <div class="col-lg-6 mt-5">
                <h5 class="card-title fw-bold">E-mail:</h5>
                    <p><i class="bi bi-envelope-fill"></i>support@easyfitz.com</p>
                    <br>



                    <h5 class="fw-bold ">Social link:</h5>
                    <p>
                        <i class="bi bi-twitter me-1"></i> Twitter <br>
                        <i class="bi bi-facebook me-1"></i> FaceBook <br>
                        <i class="bi bi-instagram  me-1"></i> Instagram
                    </p>

                    
                </div>
                    <h5 class="card-title fw-bold mb-3">Google map Location:</h5>
                    <p> <iframe class="w-100 h-400 img-thumbnail border-2 border-dark rounded mb-4"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d118147.82106509873!2d70.73889453087791!3d22.273466166686283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959c98ac71cdf0f%3A0x76dd15cfbe93ad3b!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1734684297133!5m2!1sen!2sin"
                            loading="lazy">
                        </iframe>
                    </p>
            </div>
        </div>
    </div>

   




<hr></hr>
<div class="container mt-8 p-3 p-md-6">
  <ul class="d-flex flex-wrap justify-content-center list-unstyled">
    <li class="d-flex  mx-3 mb-4">
      <span>
        <img src="Images/icon image/1161388.png" alt="Secure Payments" width="40px" height="60px">
      </span>
      <p class="mt-2">Secure Payments</p>
    </li>
    <li class="d-flex  mx-3 mb-4">
      <span>
        <img src="Images/icon image/3344943.png" alt="Cash on Delivery" width="40px" height="60px">
      </span>
      <p class="mt-2">Cash on Delivery</p>
    </li>
    <li class="d-flex  mx-3 mb-4">
      <span>
        <img src="Images/icon image/8907108.png" alt="Assured Quality" width="40px" height="60px">
      </span>
      <p class="mt-2">Assured Quality</p>
    </li>
    <li class="d-flex  mx-3 mb-4">
      <span>
        <img src="Images/icon image/11137808.png" alt="Easy Returns" width="40px" height="60px">
      </span>
      <p class="mt-2">Easy Returns</p>
    </li>
  </ul>
</div>


<hr style="border-top: 1px dashed black;"></hr>
<div class="container-fluid mt-8 p-6">
  <div class="row text-center">
    <div class="col-12 col-md-4 mb-4">
      <div class="d-flex flex-column align-items-center">
        <img src="Images/icon image/17145954.png" alt="icon" width="110px" height="60px">
        <h6 class="mt-3">EASY EXCHANGE</h6>
      </div>
    </div>
    <div class="col-12 col-md-4 mb-4">
      <div class="d-flex flex-column align-items-center">
        <img src="Images/icon image/10247158.png" alt="icon" width="110px" height="60px">
        <h6 class="mt-3">100% HANDPICKED</h6>
      </div>
    </div>
    <div class="col-12 col-md-4 mb-4">
      <div class="d-flex flex-column align-items-center">
        <img src="Images/icon image/8867287.png" alt="icon" width="110px" height="60px">
        <h6 class="mt-3">ASSURED QUALITY</h6>
      </div>
    </div>
  </div>
</div>


<?php include 'footer.php';
if (isset($_POST['contact_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $insert = "INSERT INTO `contact_inquiry`(`name`, `email`, `mobile`, `subject`, `message`) VALUES ('$name','$email','$subject','$message')";

    if ($con->query($insert)) {
        setcookie('success', "We have received your query. We will reach out to you very soon.", time() + 5, "/");
    } else {
        setcookie('error', "Failed to send the query. Please try again later.", time() + 5, "/");
    }
?>
    <script>
        window.location.href = 'contact.php';
    </script>
<?php
}
?>