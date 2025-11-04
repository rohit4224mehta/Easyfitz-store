<?php
include('header.php');
?>
<link href="css/tailwind.min.css" rel="stylesheet">


<?php
// Sample cart data - this would typically come from a database in a real application.
$cartItems = [
    ["name" => "Noble Monk Men's Regular Fit Hooded Shirt", "size" => "XL", "qty" => 1, "price" => 493.00, "image" => "Images/daniil-onischenko-LVJHabrJ2C4-unsplash.jpg"],
    ["name" => "URBANO FASHION Print Zip-Front Hooded Jacket", "size" => "XL", "qty" => 2, "price" => 2344.00, "image" => "Images/dressing_styles_1000.jpg"],
    ["name" => "URBANO FASHION Zip-Front Hooded Jacket", "size" => "XL", "qty" => 1, "price" => 628.00, "image" => "Images/selling-products2.jpg"],
    ["name" => "CYIMS Men's High-Top Sports Shoes with Lace Fastening", "size" => "UK 9", "qty" => 1, "price" => 700.00, "image" => "Images/selling-products5.jpg"]
];

$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['qty'];
}

$discount = 500.00;
$platformFee = 50.00;
$orderTotal = $total - $discount + $platformFee;
?>

<h1 class="text-center font-weight-bold p-2" style="text-shadow: 2px 2px 8px rgb(0, 0, 0); font-size: 40PX;">Shopping on Cart</h1>
  <div class="container mt-8  my-2">
  <h1 class="mb-4">My Bag (<?php echo count($cartItems); ?> items)</h1>

  <div class="row">
    <div class="col-lg-8 cart-container">
      <?php foreach ($cartItems as $item): ?>
        <div class="d-flex align-items-center border-bottom py-3">
          <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="me-3" width="100PX">
          <div class="flex-grow-1">
            <h5><?php echo $item['name']; ?></h5>
            <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#myModal">
            <p class="btn dropdown-toggle" type="button">Size: <?php echo $item['size']; ?></p> <p class="btn dropdown-toggle" type="button"> Qty: <?php echo $item['qty']; ?></p>

             </button>
             
            <p class="text-success">Savings: Rs. <?php echo number_format($item['price'], 2); ?></p>
          </div>
          <div>
            <p class="fw-bold">Rs. <?php echo number_format($item['price'], 2); ?></p>
            <button class="btn btn-sm btn-danger">Delete</button>
            <button class="btn btn-sm btn-outline-primary">Move to Wishlist</button>
          </div>
        </div>
      <?php endforeach; ?>
      <h5 class="text-right p5 mt-2"><a href="wishlist.php">+  Add from Wishlist</a></h5>
    </div>

    <!-- The size and quantity Modal start -->
    <div class="modal" id="myModal">
              <div class="modal-dialog modal-dialog-centered">
                 <div class="modal-content">
                    <div class="bg-white shadow-lg rounded-xl p-6 ">
                       <h2 class="text-xl font-semibold mb-4">Select Size</h2>
                        <div class="flex space-x-2">
                          <button class="size-button" onclick="selectSize(this)">S</button>
                          <button class="size-button" onclick="selectSize(this)">M</button>
                          <button class="size-button" onclick="selectSize(this)">L</button>
                          <button class="size-button" onclick="selectSize(this)">XL</button>
                        </div>

                        <h2 class="text-xl font-semibold mt-6 mb-4">Select Quantity</h2>
                        <div class="flex items-center space-x-4 d-flex">
                            <button class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded" onclick="decreaseQuantity()">-</button>
                           <p id="quantity" class="text-xl">1</p>
                           <button class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded" onclick="increaseQuantity()">+</button>
                        </div>
                        <p id="stock-notice" class="text-red-500 mt-2 text-sm">7 left</p>

                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white w-full py-2 mt-6 rounded-md">
                        UPDATE
                       </button>
                   </div>

  
                  </div>
                </div>
            </div>
             <!-- The size and quantity Modal End -->



    <!-- Order Summary -->
    <div class=" container-fluid mt-8 col-lg-4 mt-lg-0  my-5">
      <div class="summary-container">
        <h2 class="h4 text-center mb-3">Order Details</h2>
        <div class="d-flex justify-content-between">
         <p>Subtotal:</p>
         <p><?php echo number_format($total, 2); ?></p>
        </div>
        <div class="d-flex justify-content-between">
         <p>Shipping:</p>
         <p>TBD</p>
        </div>
        <div class="d-flex justify-content-between">
        <p>Discount:</p>
        <p class="text-danger">Rs. <?php echo number_format($discount, 2); ?></p>
      </div>
      <div class="d-flex justify-content-between">
         <p>Dilavery charges:</p>
         <p>Free <del>$20</del></p>
        </div>
      <div class="d-flex justify-content-between">
        <p>Platform Fee:</p>
        <p class="text-danger"> Rs. <?php echo number_format($platformFee, 2); ?></p>
      </div>
      <hr>
      <div class="d-flex justify-content-between border-top pt-2 fw-bold">
        <p>Estimated Total:</p>
        <p>Rs. <?php echo number_format($orderTotal, 2); ?></p>
      </div>
      <!-- Coupon Section -->
      <h2 class="h6 mt-4">Apply Coupon</h2>
        <form class="d-flex">
          <input type="text" class="form-control me-2" placeholder="Enter coupon code">
          <button type="submit" class="btn btn-dark">Apply</button>
        </form>
        <a href="login.php"><button class="btn btn-success w-100 mt-3">Proceed to Checkout</button></a>

      </div>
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

<?php
  include('footer.php');

  ?>