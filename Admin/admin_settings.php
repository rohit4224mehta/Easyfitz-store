
<?php
    include_once('inc/admin-header.php');
    ?>
    <div class="container-fluid justify-content-between d-flex mt-8 col-lg-11 mt-lg-4  my-5">
        <div>
        <h1><b style="font-size: xx-large;">SETTING</b> <br><p class="text-secondary">Easy Fitz Admin panel</p></h1>
        </div>
        <div>
            <a href="dashboard.php" class="text-secondary"><i class="bi bi-house-door-fill bg-light"></i>/setting</a>
        </div>
    </div>


    <div class="card container mt-5 p-4 border-2">
        <div class="card-header fs-3 fw-bold h-font d-flex align-items-center justify-content-between"> Contact Settings
            <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#contact">
                Edit
            </button>
        </div>
        <div class="card-body">
            <div class="row d-flex align-items-center justify-content-between">
                <div class="col-lg-6">
                    <h5 class="card-title fw-bold mb-3">Address</h5>
                    <p><i class="bi bi-geo-alt-fill"></i> Easy Fitz casual store,Bus station Road, Rajkot-360005</p>

                    <h5 class="card-title fw-bold mb-3">Google map</h5>

                    <h5 class="card-title fw-bold mb-3">Phone Number</h5>
                    <p><i class="bi bi-telephone-fill"></i> +917464059831 <br> <i class="bi bi-telephone-fill"></i> +918320929029</p>

                    <h5 class="card-title fw-bold mb-3">E-mail</h5>
                    <p><i class="bi bi-envelope-fill"></i> support@easyfitz.com</p>

                </div>
                <div class="col-lg-6 mt-5">
                    <h5 class="fw-bold mb-3">Social link</h5>
                    <p>
                        <i class="bi bi-twitter me-1"></i> Twitter <br>
                        <i class="bi bi-facebook me-1"></i> FaceBook <br>
                        <i class="bi bi-instagram  me-1"></i> Instagram
                    </p>

                    <h5 class="fw-bold mb-3">iFrame</h5>
                    <p> <iframe class="w-100 img-thumbnail border-2 border-dark rounded mb-4"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d118147.82106509873!2d70.73889453087791!3d22.273466166686283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959c98ac71cdf0f%3A0x76dd15cfbe93ad3b!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1734684297133!5m2!1sen!2sin"
                            loading="lazy">
                        </iframe>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card container mt-5 p-4 border-2 mb-4">
        <div class="card-header fs-3 fw-bold h-font d-flex align-items-center justify-content-between"> Team Management
            <button type="button" class="btn btn-dark shadow-none" data-bs-toggle="modal" data-bs-target="#m_team">
                Edit
            </button>
        </div>
        <div class="card-body bg-dark">
            <div class="row  d-flex align-items-center justify-content-between">
                <div class="col-lg-4 col-md-12">
                    <div class="swiper-slide bg-white text-center overflow-hidden rounded mb-sm-3 mb-md-2">
                        <img src="img/products/man clothes/-473Wx593H-442655289-green-MODEL3.avif" class="w-100 " style="height: 500px; object-fit: cover;">
                        <div class="d-flex align-items-center justify-content-between m-2 mx-3 m-xs-0 non">
                            <h5 class="mt-2 fw-bold">Rohan Shah </h5>
                            <button class="btn btn-danger btn-md">Delete</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="swiper-slide bg-white text-center overflow-hidden rounded mb-sm-3 mb-md-2">
                        <img src="img/products/daniil-onischenko-LVJHabrJ2C4-unsplash.jpg" class="w-100" style="height: 500px; object-fit: cover;">
                        <div class="d-flex align-items-center justify-content-between m-2 mx-3 m-xs-0 non">
                            <h5 class="mt-2 fw-bold">Galio yao</h5>
                            <button class="btn btn-danger btn-md">Delete</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="swiper-slide bg-white text-center overflow-hidden rounded mb-sm-3 mb-md-2">
                        <img src="img/products/man clothes/-473Wx593H-461725396-maroon-MODEL.avif" class="w-100" style="height: 500px; object-fit: cover;">
                        <div class="d-flex align-items-center justify-content-between m-2 mx-3 m-xs-0 non">
                            <h5 class="mt-2 fw-bold">Elliana</h5>
                            <button class="btn btn-danger btn-md">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="contact" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center h-font">
                        <i class="bi bi-person-vcard-fill fs-3 me-2"></i>
                        Register
                    </h5>
                    <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="setting">
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-12 p-0 mb-3">
                                    <label for="address" class="form-label">Address : </label>
                                    <textarea class="form-control shadow-none" id="address" name="address"
                                        rows="2" placeholder="Enter Address :"></textarea>
                                </div>
                                <div class="col-md-6 ps-0 mb-3">
                                    <label class="form-label" for="phone">Phone number-1 : </label>
                                    <input type="number" name="phone1" id="phone" class="form-control shadow-none" shadow-none placeholder="Enter Phone number-1 :">
                                </div>
                                <div class="col-md-6 ps-0 mb-3">
                                    <label class="form-label" for="icon">Social Link :</label>
                                    <input type="text" name="icon" id="icon" class="form-control shadow-none" shadow-none placeholder="Enter Social link :">
                                </div>
                                <div class="col-md-6 ps-0 mb-3">
                                    <label class="form-label" for="phone">Phone number-2 : </label>
                                    <input type="number" name="phone2" id="phone2" class="form-control shadow-none" shadow-none placeholder="Enter Phone number-2 :">
                                </div>
                                <div class="col-md-6 p-0 mb-3">
                                    <label for="email" class="form-label">Email : </label>
                                    <input type="email" id="email" class="form-control shadow-none" name="email" shadow-none placeholder="Enter Email :">
                                </div>
                                <div class="col-md-12 p-0 mb-3">
                                    <label for="map" class="form-label">Map Link : </label>
                                    <textarea class="form-control shadow-none" id="map" name="map"
                                        rows="2" placeholder="Enter Map link :"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="text-center my-1">
                            <button type="submit" class="btn btn-dark shadow-none">Register</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="m_team" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title d-flex align-items-center h-font">
                        <i class="bi bi-person-circle fs-3 me-2"></i> Team
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form id="manage_team" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <label for="team">Choose Photo :</label>
                        <input type="file" name="team" id="team" class="mb-1 col-md-12 form-control"> <br>

                        <label for="name">Name :</label>
                        <input type="text" name="name" id="name" placeholder="Enter Name :" class="form-control col-md-12">
                        <div class="d-flex align-items-end justify-content-between mb-2">
                            <button type="submit" class="btn btn-dark shadow mt-3" name="login">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            
            $("#manage_team").validate({
                rules: {
                    team: {
                        required: true,
                    },
                    name: {
                        required: true,
                        minlength: 3,
                        maxlength: 50
                    }
                },
                messages: {
                    team: {
                        required: "Please upload a photo.",
                    },
                    name: {
                        required: "Please enter the name.",
                        minlength: "Name must be at least 3 characters long.",
                        maxlength: "Name cannot exceed 50 characters."
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass("text-danger");
                    error.insertAfter(element);
                },
                highlight: function(element) {
                    $(element).addClass("is-invalid");
                },
                unhighlight: function(element) {
                    $(element).removeClass("is-invalid");
                },
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#setting").validate({
                rules: {
                    address: {
                        required: true,
                        maxlength: 40
                    },
                    phone1: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    phone2: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    icon: {
                        required: true
                    },
                    map: {
                        required: true,
                        minlength: 10,
                        maxlength: 50
                    }
                },
                messages: {
                    address: {
                        required: "Please enter the address.",
                        maxlength: "Address cannot exceed 40 characters."
                    },
                    phone1: {
                        required: "Please enter phone number 1.",
                        digits: "Please enter a valid 10-digit number.",
                        minlength: "Phone number must be exactly 10 digits.",
                        maxlength: "Phone number must be exactly 10 digits."
                    },
                    phone2: {
                        required: "Please enter phone number 2.",
                        digits: "Please enter a valid 10-digit number.",
                        minlength: "Phone number must be exactly 10 digits.",
                        maxlength: "Phone number must be exactly 10 digits."
                    },
                    email: {
                        required: "Please enter your email address.",
                        email: "Please enter a valid email address."
                    },
                    icon: {
                        required: "Please enter the social link."
                    },
                    map: {
                        required: "Please enter the map link.",
                        minlength: "Map link must be at least 10 characters long.",
                        maxlength: "Map link cannot exceed 50 characters."
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass("text-danger"); // Add Bootstrap error styling
                    error.insertAfter(element); // Place error message below the input
                },
                highlight: function(element) {
                    $(element).addClass("is-invalid"); // Add Bootstrap invalid class
                },
                unhighlight: function(element) {
                    $(element).removeClass("is-invalid"); // Remove Bootstrap invalid class
                }
            });
        });
    </script>

<?php 
     include_once('inc/admin-footer.php');
?>