<?php
include('header.php');
?>
<link href="css/tailwind.min.css" rel="stylesheet">

<div class="container d-flex">
        <!-- Contact Form -->
        <div class="container border rounded shadow-sm bg-light mt-5 p-5 my-5">
            <form id="contactForm" action="submit_form.php" method="POST" class="needs-validation" enctype="multipart/form-data">
                <!-- contact Field -->
                <div class="mb-3 mt-3">
                    <label for="name" class="form-label">Contact Details:</label>
                    <input type="text" class="form-control border-2 border-dark" id="name" name="name" placeholder="Name*">
                    <input type="number" class="form-control border-2 border-dark" id="number" name="number" placeholder="Mobile number*">
                </div>

                <!-- addres Field -->
                <div class="mb-3 mt-3">
                    <label for="email" class="form-label">Address:</label>
                    <input type="pincode" class="form-control border-2 border-dark" id="Pincode" name="Pincode" placeholder="Enter your Pin code*">
                    <input type="address" class="form-control border-2 border-dark" id="address" name="address" placeholder="Address(House No,Building,street,Area)*">
                    <input type="town" class="form-control border-2 border-dark" id="town" name="town" placeholder="Locality/Town*">
                    <input type="district" class="form-control border-2 border-dark" id="district" name="district" placeholder="District/City*">
                    <input type="state" class="form-control border-2 border-dark" id="state" name="state" placeholder="State*">
                    
                </div>

                 <!-- Checkbox Field -->
                 <div class="mb-3">
                    <input type="checkbox" id="terms" name="terms">
                    <label for="default">Make this my default address</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submit-btn" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect">Add Address</button>
            </form>
        </div>

        <!-- Order Summary -->
    <!-- <div class=" container mt-8 border my-5">
      <div class="summary-container">
        <h2 class="h4 text-center mb-3">Order Details</h2>
        <div class="d-flex justify-content-between">
         <p>Subtotal:</p>
         <p>Rs. 6,509.00</p>
        </div>
        <div class="d-flex justify-content-between">
         <p>Shipping:</p>
         <p>TBD</p>
        </div>
        <div class="d-flex justify-content-between">
        <p>Discount:</p>
        <p class="text-danger">Rs. 500.00</p>
      </div>
      <div class="d-flex justify-content-between">
         <p>Dilavery charges:</p>
         <p>Free <del>$20</del></p>
        </div>
      <div class="d-flex justify-content-between">
        <p>Platform Fee:</p>
        <p class="text-danger"> Rs. 50.00</p>
      </div>
      <hr>
      <div class="d-flex justify-content-between border-top pt-2 fw-bold">
        <p>Estimated Total:</p>
        <p>Rs. 6,059.00</p>
      </div>
      Coupon Section -->
      <!-- <h2 class="h6 mt-4">Apply Coupon</h2>
        <form class="d-flex">
          <input type="text" class="form-control me-2" placeholder="Enter coupon code">
          <button type="submit" class="btn btn-dark">Apply</button>
        </form>
        <button class="btn btn-success w-100 mt-3">Proceed to Payment</button>

      </div>
    </div> -->

    <!-- payment option    -->
    <div class=" container mt-8 border my-5 ">
      <h2 class="h4 text-center mb-3">Payment Options</h2>
      <div class=" justify-content-around">
        <div class="payment-option">
          <input type="radio" id="paypal" name="payment" value="paypal">
          <label for="paypal">
            <!-- <img src="" alt="PayPal" class="payment-logo"> -->
            <p class="payment-text">PayPal</p>
          </label>
        </div>
        <div class="payment-option">
          <input type="radio" id="stripe" name="payment" value="stripe">
          <label for="stripe">
            <!-- <img src="images/stripe.png" alt="stripe" class="payment-logo"> -->
            <p class="payment-text">Credit/Debit Card:</p>
          </label>
        
          <div class="payment-info">
            <input type="text" class="form-control mb-2" placeholder="Card Number">
            <input type="text" class="form-control mb-2" placeholder="CVC">
            <input type="text" class="form-control mb-2" placeholder="Expiration Date">
            <input type="text" class="form-control mb-2" placeholder="Name on Card">
          </div><br>
        <input type="radio" class="radio" id="radio">Cash on delivery
          <button class="btn btn-success w-100 mt-3">Pay Now</button>
     
          </div>
      </div>
   </div>
</div>

    <!-- JavaScript for Validation and AJAX Submission -->
    <script>
        $(document).ready(function() {
            // Add custom validation methods
            $.validator.addMethod("lettersonly", function(value, element) {
                return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
            }, "Please enter only letters.");

            // Initialize form validation
            $('#contactForm').validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3,
                        maxlength: 20,
                        lettersonly: true
                    },
                    number: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    pincode:{
                        required: true,
                        digits: true,
                        minlength: 6,
                        maxlength: 6
                    },
                    address:{
                        required: true
                    },town:{
                        required: true
                    },
                    district:{
                        required: true
                    },
                    state:{
                        required: true
                    },
                    default:{
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: "Name is required.",
                        minlength: "Name should be at least 3 characters long.",
                        maxlength: "Name should not exceed 20 characters.",
                        lettersonly: "Name should only contain letters."
                    },
                    number: {
                        required: "Mobile number is required.",
                        digits: "Please enter a valid mobile number.",
                        minlength: "Your mobile number should be of 10 digits.",
                        maxlength: "Your mobile number should be of 10 digits."
                    },
                    pincode:{
                        required: "Pincode is required.",
                        digits: "Please enter a valid pincode.",
                        minlength: "Your pincode should be of 6 digits.",
                        maxlength: "Your pincode should be of 6 digits."
                    },
                    address:{
                        required: "Address is required."
                    },
                    town:{
                        required: "Town is required."
                    },
                    district:{
                        required: "District is required."
                    },
                    state:{
                        required: "State is required."
                    },terms: {
                        required: true
                    }, 
                    default: {
                        required: "Please agree to the terms and conditions."
                    }
                },
                errorElement: "div",
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    error.insertAfter(element);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                },
                submitHandler: function(form) {
                    // Submit form via AJAX if valid
                    var formData = new FormData(form);
                    $.ajax({
                        url: "submit_form.php",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            alert("Your form submitted successfully!<br>Thank you for contacting us! We will get back to you soon."); // Show success message
                            $('#contactForm').trigger('reset'); // Reset form
                        },
                        error: function(xhr, status, error) {
                            alert("An error occurred. Please try again."); // Show error message
                        }
                    });
                }
            });
        });
    </script>

<?php
// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate inputs
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['message']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Process the data (e.g., save to database or send email)
    // Example: Send an email
    $to = "your-email@example.com"; // Replace with your email
    $subject = "New Contact Form Submission";
    $body = "Name: $name\nEmail: $email\nMessage: $message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "Thank you for contacting us! We will get back to you soon.";
    } else {
        echo "Sorry, there was an error sending your message. Please try again later.";
    }
}
?>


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

 
<?php
  include('footer.php');

  ?>