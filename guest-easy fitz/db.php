<?php
// Database configuration
$host = 'localhost'; // Replace with your database host
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password
$database = 'myweb_easyfitz'; // Replace with your database name

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optionally, you can set the charset to utf8
$conn->set_charset("utf8");

// Function to close the database connection
function closeConnection($conn) {
    $conn->close();
}

?>