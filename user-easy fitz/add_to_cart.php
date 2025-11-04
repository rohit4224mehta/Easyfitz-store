<?php
session_start();
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "your_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming you have a user session
$user_id = $_SESSION['user_id']; // You need to set this when the user logs in

$product_name = $_POST['product_name'];
$price = $_POST['price'];
$image = $_POST['image'];

// Default size and quantity
$size = 'M'; // You can modify this to get from a form input
$quantity = 1; // You can modify this to get from a form input

$sql = "INSERT INTO cart_items (user_id, product_name, size, quantity, price, image)
        VALUES ('$user_id', '$product_name', '$size', '$quantity', '$price', '$image')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
header("Location: cart.php"); // Redirect to cart page
?>