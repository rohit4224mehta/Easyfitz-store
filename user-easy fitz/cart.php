<?php
include('header.php');
?>
<link href="css/tailwind.min.css" rel="stylesheet">
<?php
// session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "easy_fitz-user";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// $user_id = $_SESSION['user_id']; // Assuming you have a user session

$sql = "SELECT * FROM cart_items WHERE user_id = 1";
$result = $conn->query($sql);

$cartItems = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
    }
}

$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

$discount = 500.00;
$platformFee = 50.00;
$orderTotal = $total - $discount + $platformFee;

$conn->close();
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
                    <h5><?php echo $item['product_name']; ?></h5>
                    <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#myModal">
                    <p class="btn dropdown-toggle" type="button">Size: <?php echo $item['size']; ?></p> <p class="btn dropdown-toggle" type="button"> Qty: <?php echo $item['quantity']; ?></p>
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
            <button class="btn btn-success w-100 mt-3"><a href="checkout.php">Proceed to Checkout</a></button>
        </div>
    </div>
</div>
</div>
<?php
  include('footer.php');

  ?>