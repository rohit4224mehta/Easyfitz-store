<?php
include('header.php');
?>
<link href="css/tailwind.min.css" rel="stylesheet">

<h1 class="text-center font-weight-bold p-6 mt-6" style="text-shadow: 2px 2px 8px rgb(0, 0, 0); font-size: 40PX;">      Change Password</h1>

<div class="container d-flex">
        <!-- Contact Form -->
        <div class="container border rounded shadow-sm bg-light mt-5 p-5 my-5">
            <form id="contactForm" action="submit_form.php" method="POST" class="needs-validation" enctype="multipart/form-data">
                <!-- Name Field -->
                <div class="mb-3 mt-3">
                    <label for="name" class="form-label">Old password:</label>
                    <input type="password" class="form-control border-2 border-dark" id="o_password" name="o_password" placeholder="Enter old password">
                </div>

                <!-- Email Field -->
                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" data-validation="required" name="password">
                    <div class="error" id="passwordError"></div>
                </div>

                <!-- Message Field -->
                <div class="mb-3 mt-3">
                    <label for="message" class="form-label">Conform password</label>
                    <input type="password" class="form-control border-2 border-dark" id="c_password" name="c_password" placeholder="Enter conform password">
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submit-btn" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect">Submit</button>
            </form>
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
                   o_password:{
                    required: true,
                    minlength: 8,
                    maxlength: 20,
                   
                   },
                   n_password:{
                    required: true,
                    minlength: 8,
                    maxlength: 20,
                   },
                   c_password:{
                    required: true,
                   equalTo: 'n_password'
                   }
                },
                messages: {
                    o_password:{
                        required: "Please enter old password.",
                        minlength: "Old password must be at least 8 characters long.",
                        maxlength: "Old password cannot be longer than 20 characters."
                    },
                    n_password:{
                        required: "Please enter new password.",
                        minlength: "New password must be at least 8 characters long.",
                        maxlength: "New password cannot be longer than 20 characters."
                    },
                    c_password:{
                        required: "Please enter conform password.",
                        equalTo: "Passwords do not match."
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
