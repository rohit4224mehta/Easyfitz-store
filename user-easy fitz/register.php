<?php
include('header.php');
?>
<style>
    .hover-effect:hover {
            background-color: #333;
            color: #fff;
        }
        .invalid-feedback {
            display: block;
        }
</style>


<div class="container d-flex">
        <!-- Contact Form -->
        <div class="container border rounded shadow-sm bg-light mt-5 p-5 my-5">
            <h1 class="text-center font-weight-bold p-6 mt-6" style="text-shadow: 2px 2px 8px rgb(0, 0, 0); font-size: 40px;">Register Now</h1>
            <form id="contactForm" action="submit_form.php" method="POST" class="needs-validation" enctype="multipart/form-data">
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

                <!-- Gender Field -->
                <div class="mb-3">
                    <label for="pwd">Select Gender:</label><br>
                    <input type="radio" name="gender" value="Male"> Male
                    <input type="radio" name="gender" value="Female"> Female
                    <span id="gender-error"></span>
                </div>

                <!-- Checkbox Field -->
                <div class="mb-3">
                    <input type="checkbox" id="terms" name="terms">
                    <label for="terms">By registration, agree to the <a href="terms&condition.php">terms and conditions</a></label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submit-btn" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect">Submit</button>
            </form>
        </div>
    </div>

    <!-- OTP Popup -->
    <div id="otp-popup" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="otpLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="otpLabel">Enter OTP</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="text" id="otp" class="form-control border-2 border-dark" placeholder="Enter OTP">
                    <small class="text-muted">Check your email for the OTP.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="verify-btn">Verify</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Validation, OTP, and AJAX Submission -->
    <script>
        $(document).ready(function() {
            let generatedOTP = ""; // Store the generated OTP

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
                    email: {
                        required: true,
                        email: true
                    },
                    number: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    gender: {
                        required: true
                    },
                    terms: {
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
                    email: {
                        required: "Email is required.",
                        email: "Please enter a valid email address."
                    },
                    number: {
                        required: "Mobile number is required.",
                        digits: "Please enter a valid mobile number.",
                        minlength: "Your mobile number should be of 10 digits.",
                        maxlength: "Your mobile number should be of 10 digits."
                    },
                    gender: {
                        required: "Gender is required."
                    },
                    terms: {
                        required: "Please agree to the terms and conditions."
                    }
                },
                errorElement: "div",
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    if (element.attr('name') == "gender") {
                        error.insertAfter('#gender-error');
                    } else {
                        error.insertAfter(element);
                    }
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                },
                submitHandler: function(form) {
                    // Generate a random 6-digit OTP
                    generatedOTP = Math.floor(100000 + Math.random() * 900000);
                    alert(`OTP sent to your email: ${generatedOTP}`); // Simulate sending OTP

                    // Show the OTP popup
                    $('#otp-popup').modal('show');
                }
            });

            // Verify OTP
            $('#verify-btn').click(function() {
                const enteredOTP = $('#otp').val();
                if (enteredOTP == generatedOTP) {
                    alert("OTP verified successfully!");

                    // Submit the form data via AJAX
                    const formData = new FormData($('#contactForm')[0]);
                    $.ajax({
                        url: "submit_form.php",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            alert("Your registration should successfully!\nThank you for registering!");
                            $('#contactForm').trigger('reset'); // Reset form
                            $('#otp-popup').modal('hide'); // Hide OTP popup
                        },
                        error: function(xhr, status, error) {
                            alert("An error occurred. Please try again.");
                        }
                    });
                } else {
                    alert("Invalid OTP. Please try again.");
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

<?php
  include('footer.php');

  ?>