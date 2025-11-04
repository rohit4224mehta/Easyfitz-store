<?php
include('header.php');
?>

<style>

  /* body section */
  /* Carousel Height and Background */
  #demo {
      height: 100vh;
      
      background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.9)), #000;
    }

    /* Styling for Images */
    .carousel-item img {
      height: 100vh;
      width: 100%;
      object-fit: cover;
      opacity: 0.9;
    }

    /* Text Styling */
    .carousel-caption {
      bottom: 20%;
      color: white;
      text-shadow: 2px 2px 8px rgb(0, 0, 0);

    }

    .carousel-caption h4 {
      font-size: 2rem;
      font-weight: 700;
      color: #ffcc00;
    }

    .carousel-caption h3 {
      font-size: 2.5rem;
      font-weight: 800;
      text-transform: uppercase;
    }

    .carousel-caption h1 {
      font-size: 3.5rem;
      font-weight: bold;
      letter-spacing: 2px;
    }

    .carousel-caption p {
      font-size: 1.2rem;
      font-weight: 400;
      line-height: 1.6;
      margin-top: 1rem;
    }

    /* Badge/Button Styling */
    .carousel-caption a .badge {
      font-size: 1.2rem;
      padding: 10px 20px;
      background: #ffcc00;
      color: #000;
      text-transform: uppercase;
      border-radius: 30px;
      transition: 0.3s ease-in-out;
    }

    .carousel-caption a .badge:hover {
      background: #fff;
      color: #000;
    }

    /* Control Buttons */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      filter: invert(1);
      width: 40px;
      height: 40px;
    }

    /* Indicators/Dots */
    .carousel-indicators button {
      background-color: #ffcc00;
      width: 12px;
      height: 12px;
      border-radius: 50%;
    }

    .carousel-indicators .active {
      background-color: white;
    }
/* best seller style section  */

.image-container:hover .overlay {
    opacity: 1;
    transition: opacity 0.3s ease-in-out;
  }

  .hover-effect:hover {
    background-color: white !important;
    color: black !important;
    border: 1px solid black;
  }
  
  .card {
    transition: transform 0.3s ease;
  }

  .card:hover {
    transform: translateY(-10px);
  }


/* offer time counter section style  */

.container-wrapper {
      position: relative;
      text-align: center;
    }
    .centered-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      
      color: black;
      padding: 10px 20px;
      border-radius: 8px;
    }

    .container-wrapper {
      position: relative;
      text-align: center;
    }
    .centered-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: rgba(0, 0, 0, 0.5);
      color: white;
      padding: 20px;
      border-radius: 8px;
      width: 70%;
    }
    .countdown-timer h4 {
      font-size: 1.5rem;
      color: #ffc107;
    }
    .centered-text {
      bottom: 20%;
      color: white;
      text-shadow: 2px 2px 8px rgb(255, 0, 0);
    }
    /* button     */
    .centered-text a .badge {
      font-size: 1.2rem;
      padding: 10px 20px;
      background: #ffcc00;
      color: #000;
      text-transform: uppercase;
      border-radius: 30px;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.89);

      transition: 0.3s ease-in-out;
    }

    .centered-text a .badge:hover {
      background: #fff;
      color: #000;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.89);

    }
</style>

 <!-- body main section  -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">
    <!-- Indicators/Dots Part -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <!-- The Slideshow/Carousel part -->
    <div class="carousel-inner">
      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img src="Images/photo-1490481651871-ab68de25d43d.avif" alt="Summer Collection">
        <div class="carousel-caption text-center">
          <h4 class="text-danger">From $19.90</h4>
          <h3>TOP 2025</h3>
          <h1>Summer Collection</h1>
          <p>Welcome to the Summer Collection at Easy Fitz Casual Store! Embrace the season with our fresh and vibrant range of clothing, designed to keep you cool and stylish all summer long. From breezy dresses to trendy shorts, discover the perfect blend of comfort and fashion.</p>
          <a href="shop-man.php"><span class="badge">Shop Now</span></a>
        </div>
      </div>
      <!-- Slide 2 -->
      <div class="carousel-item">
        <img src="Images/image00010.webp" alt="Louis Vuitton">
        <div class="carousel-caption text-center">
          <h4>From $45.90</h4>
          <h3>2025 Top Brand</h3>
          <h1>Louis Vuitton</h1>
          <p>Louis Vuitton remains the epitome of sophistication and elegance, offering timeless designs for the modern individual.</p>
          <a href="shop-man.php"><span class="badge">Shop Now</span></a>
        </div>
      </div>
      <!-- Slide 3 -->
      <div class="carousel-item">
        <img src="Images/banner-image3.jpg" alt="CoutureCraze Styles">
        <div class="carousel-caption text-center">
          <
          <h1>Casual Collection</h1>
          <p>Welcome to Easy Fitz Casual Store! Explore our trendy casual collection, designed for comfort and style. Whether you're looking for everyday essentials or laid-back weekend wear, we've got you covered with the latest in fashion. Shop now!</p>
          <a href="shop-man.php"><span class="badge">Shop Now</span></a>
        </div>
      </div>
    </div>

    <!-- Left and Right Controls the page -->
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto slide transition (every 3 seconds)
    const carousel = new bootstrap.Carousel('#demo', {
      interval: 3000,
      ride: 'carousel'
    });
  </script>

<!-- <div class="p-5 my-5 border d-inline-flex">
  
  <div class="card container pt-5 my-5 border" style="width:4000px">
    <img class="card-img-top" src="Images/fashion-style-boys-fashion-pose.jpg" alt="image" style="width:100%">
    <div class="card-body">
      <h4 class="card-title">John Doe</h4>
      <p class="card-text">Some example text some example text. John Doe is an architect and engineer</p>
      <a href="#" class="btn btn-primary">See Profile</a>
    </div>
  </div>
  <br>
  
  
    <div class="card-body">
      <h4 class="card-title">Jane Doe</h4>
      <p class="card-text">Some example text some example text. Jane Doe is an architect and engineer</p>
      <a href="#" class="btn btn-primary">See Profile</a>
    </div>
    <img class="card-img-bottom" src="Images/camera-4921646_1280.jpg" alt="image" style="width:100%">
  </div>
</div> -->

<!-- Best Seller Product Section -->
<div class="best-seller container p-5 my-5 border rounded shadow-sm bg-light">
  <h2 class="text-center mb-4 fw-bold text-dark"><b>Best Sellers</b></h2>
  <p class="text-secondary text-center mb-4">
    Discover the products loved by our customers—timeless, stylish, and perfect for every occasion.
  </p>

 <!-- Carousel Container -->
<div id="productCarousel" class="carousel slide">
  <!-- Carousel Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
  </div>

  <!-- Carousel Inner -->
  <div class="carousel-inner">
    <!-- Slide 1 (Three Cards) -->
    <div class="carousel-item active">
      <div class="row g-4 justify-content-center">
        <!-- Product 1 -->
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100 border-0 shadow rounded">
            <div class="image-container position-relative">
              <img src="Images/-473Wx593H-700989710-khaki-MODEL2.avif" class="card-img-top img-fluid" alt="Men Track Pants" style="height: 300px; object-fit: cover;">
              <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 style="color:chocolate;">PARALIANS</h5>
              <h6 class="card-title text-secondary">Men Track Pants</h6>
              <div class="price d-inline-flex align-items-center text-success fw-bold">
                <span>₹338</span>
                <del class="ms-2 text-muted">₹1,299</del><i class="text-secondary">(74% off)</i>
              </div>
              <div class="rating mt-2 text-danger">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
              </div>
              <a href="#" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect" onclick="myFunction()">Add to Cart</a>
            </div>
          </div>
        </div>

        <!-- Product 2 -->
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100 border-0 shadow rounded">
            <div class="image-container position-relative">
              <img src="Images/man clothes/fashion-and-youth-black-sweat-shirts-men-regular-fit-sweatshirt.avif" class="card-img-top img-fluid" alt="Men Track Pants" style="height: 300px; object-fit: cover;">
              <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 style="color:chocolate;">FASHION AND YOUTH</h5>
              <h6 class="card-title text-secondary">Men Regular Fit Sweatshirt</h6>
              <div class="price d-inline-flex align-items-center text-success fw-bold">
                <span>₹498</span>
                <del class="ms-2 text-muted">₹1,999</del><i class="text-secondary">(75% off)</i>
              </div>
              <div class="rating mt-2 text-danger">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
              </div>
              <a href="#" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect" onclick="myFunction()">Add to Cart</a>
            </div>
          </div>
        </div>

        <!-- Product 3 -->
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100 border-0 shadow rounded">
            <div class="image-container position-relative">
              <img src="Images/Kids clothes/-473Wx593H-700871848-offwhite-MODEL6.avif" alt="Men Track Pants" style="height: 300px; object-fit: cover;">
              <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 style="color:chocolate;">FASHION DREAM</h5>
              <h6 class="card-title text-secondary">Women Embroidery Kurta Suit Set</h6>
              <div class="price d-inline-flex align-items-center text-success fw-bold">
                <span>₹1,311</span>
                <del class="ms-2 text-muted">₹3,449</del><i class="text-secondary">(62% off)</i>
              </div>
              <div class="rating mt-2 text-danger">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
              </div>
              <a href="#" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect" onclick="myFunction()">Add to Cart</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Slide 2 (Three Cards) -->
    <div class="carousel-item">
      <div class="row g-4 justify-content-center">
        <!-- Product 4 -->
        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <div class="card h-100 border-0 shadow rounded">
            <div class="image-container position-relative">
              <img src="Images/Kids clothes/-473Wx593H-701027553-multi-MODEL.avif" class="card-img-top img-fluid" alt="Men Track Pants" style="height: 300px; object-fit: cover;">
              <div class="overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 opacity-0 hover-opacity">
                <a href="#" class="btn btn-light btn-sm my-2">Quick View</a>
              </div>
            </div>
            <div class="card-body text-center">
              <h5 style="color:chocolate;">J & JP</h5>
              <h6 class="card-title text-secondary">Boys Camouflage Pants and T-shirt Set</h6>
              <div class="price d-inline-flex align-items-center text-success fw-bold">
                <span>₹399</span>
                <del class="ms-2 text-muted">₹2,197</del><i class="text-secondary">(80% off)</i>
              </div>
              <div class="rating mt-2 text-danger">
                <i class="fas fa-star" data-value="1"></i>
                <i class="fas fa-star" data-value="2"></i>
                <i class="fas fa-star" data-value="3"></i>
                <i class="fas fa-star" data-value="4"></i>
                <i class="fas fa-star" data-value="5"></i>
              </div>
              <a href="#" class="btn btn-dark mb-2 text-light fw-bold w-100 mt-3 hover-effect" onclick="myFunction()">Add to Cart</a>
            </div>
          </div>
        </div>

        <!-- Add more products here if needed -->
      </div>
    </div>
  </div>

  <!-- Carousel Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


<!-- Offer Time Section -->
<?php
// Set the end date and time for the offer
$end_date = "2025-04-09 23:59:59"; // Format: YYYY-MM-DD HH:MM:SS
$end_timestamp = strtotime($end_date);
$current_timestamp = time();

// Calculate the remaining time
$time_remaining = $end_timestamp - $current_timestamp;

if ($time_remaining > 0) {
    $days = floor($time_remaining / (60 * 60 * 24));
    $hours = floor(($time_remaining % (60 * 60 * 24)) / (60 * 60));
    $minutes = floor(($time_remaining % (60 * 60)) / 60);
    $seconds = $time_remaining % 60;
} else {
    $days = $hours = $minutes = $seconds = 0; // If time is up
}
?>




  <div class="container p-5 my-5 border bg-light text-dark rounded">
    <h2 class="text-center mb-4 text-dark"><b>Offer Time Countdown</b></h2>
    <p class="text-center text-secondary mb-4">Hurry up! Grab your favorite products before the offer ends!</p>

    <div class="container mt-5 container-wrapper">
      <div class="row g-2">
        <div class="col-md-6">
          <img src="Images/product-8.jpg" class="img-fluid rounded" alt="Product 1" height="500">
        </div>
        <div class="col-md-6">
          <img src="Images/product-4.jpg" class="img-fluid rounded" alt="Product 2" height="500">
        </div>
      </div>

      <!-- Countdown Timer and Button -->
      <div class="centered-text">
        <?php if ($time_remaining > 0): ?>
          <div class="timer mb-3 text-center">
            <h1>Time Remaining:</h1>
            <div class="countdown-timer">
              <h4>
                <span id="days"><?= $days; ?></span> <strong>d</strong> :
                <span id="hours"><?= $hours; ?></span> <strong>h</strong> :
                <span id="minutes"><?= $minutes; ?></span> <strong>m</strong> :
                <span id="seconds"><?= $seconds; ?></span> <strong>s</strong>
              </h4>
            </div>
          </div>
       <p class="text-center text-light mb-4">Click below to secure your favorites before they're gone!</p>

       <a href="shop-man.php"><span class="badge">Shop Now</span></a>
        <?php else: ?>
          <h3 class="text-danger">The offer has expired!</h3>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script>
    // Update the countdown timer every second
    setInterval(function () {
      const days = document.getElementById('days');
      const hours = document.getElementById('hours');
      const minutes = document.getElementById('minutes');
      const seconds = document.getElementById('seconds');

      let timeRemaining = <?= $time_remaining; ?> - Math.floor(Date.now() / 1000) + <?= $current_timestamp; ?>;

      if (timeRemaining > 0) {
        const d = Math.floor(timeRemaining / (60 * 60 * 24));
        const h = Math.floor((timeRemaining % (60 * 60 * 24)) / (60 * 60));
        const m = Math.floor((timeRemaining % (60 * 60)) / 60);
        const s = timeRemaining % 60;

        days.innerText = d;
        hours.innerText = h;
        minutes.innerText = m;
        seconds.innerText = s;
      } else {
        document.querySelector('.timer').innerHTML = '<h3 class="text-danger">The offer has expired!</h3>';
      }
    }, 1000);
  </script>









  <!-- Newsletter subscription section -->
   <hr style="border-top: 1px dashed black;"></hr>
<div class="subscribe">
    <div class="container p-5 my-5 border bg-light text-dark rounded">
        <div class="row">
            <!-- Left Column (Subscription Form) -->
            <div class="col-12 col-md-8">
                <div class="section-heading">
                    <h2><b>By Subscribing To Our Newsletter You <br>Can Get 30% Off</b></h2>
                    <span class="text-secondary"><i>As a subscriber, you'll know about our summer clearance sale before anyone else!</i></span>
                </div>
                <form id="subscribe" action="" method="POST" novalidate>
                    <div class="row">
                        <!-- Name Input -->
                        <div class="col-12 col-md-5 mb-3">
                            <fieldset>
                                <input name="name" type="text" id="name" class="form-control border-2 border-dark" placeholder="Your Name">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </fieldset>
                        </div>
                        <!-- Email Input -->
                        <div class="col-12 col-md-5 mb-3">
                            <fieldset>
                                <input name="email" type="email" id="email" class="form-control text-i border-2 border-dark" placeholder="Your Email Address">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </fieldset>
                        </div>
                        <!-- Submit Button -->
                        <div class="col-12 col-md-2 mb-3">
                            <fieldset>
                                <button type="submit" id="form-submit" class="btn btn-dark"><i class="fa fa-paper-plane" style="color:white"></i></button>
                            </fieldset>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Right Column (Contact Information) -->
            <div class="col-12 col-md-4">
            <div class="row">
                <div class="col-6 mb-3">
                 <ul style="list-style-type: none; padding-left: 0;">
                   <li><b>Store Location:</b><br><span class="text-secondary">Rajkot, Bus Station Road, Gujarat, India</span></li>
                   <li><b>Phone:</b><br><span class="text-secondary">+91 7464 059 831</span></li>
                   <li><b>Office Location:</b><br><span class="text-secondary">Bus Station Road</span></li>
                 </ul>
            </div>
            <div class="col-6 mb-3">
             <ul style="list-style-type: none; padding-left: 0;">
                <li><b>Work Hours:</b><br><span class="text-secondary">07:30 AM - 9:30 PM Daily</span></li>
                <li><b>Email:</b><br><span class="text-secondary">support@easyfitz.com</span></li>
                <li><b>Social Media:</b><br><span class="text-secondary">
                  <a href="#" style="text-decoration: none; color:silver;">Facebook</a>, 
                  <a href="#" style="text-decoration: none; color:silver;">Instagram</a>, 
                  <a href="#" style="text-decoration: none; color:silver;">Twitter</a>, 
                  <a href="#" style="text-decoration: none; color:silver;">LinkedIn</a>, 
                  <a href="#" style="text-decoration: none; color:silver;">Shopify</a></span>
                </li>
             </ul>
           </div>
          </div>
          </div>
        </div>
    </div>
</div>
</div>



<script>
    $(document).ready(function () {
        
        $("#subscribe").submit(function (e) {
            e.preventDefault(); 
            var isValid = true;

            
            var name = $("#name").val().trim();
            if (name === "") {
                isValid = false;
                $("#name").next(".invalid-feedback").show();
            } else {
                $("#name").next(".invalid-feedback").hide();
            }

            
            var email = $("#email").val().trim();
            var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (email === "") {
                isValid = false;
                $("#email").next(".invalid-feedback").text("Please enter your email address.").show();
            } else if (!emailPattern.test(email)) {
                isValid = false;
                $("#email").next(".invalid-feedback").text("Please enter a valid email address.").show();
            } else {
                $("#email").next(".invalid-feedback").hide();
            }

            
            if (isValid) {
                alert("Form successfully submitted!");
                ;
            }
        });

        
        $("input").focus(function () {
            $(this).next(".invalid-feedback").hide();
        });
    });
</script>

<!-- ***** Newsletter subscription section Ends ***** -->

  
<?php
  include('footer.php');

  ?>


