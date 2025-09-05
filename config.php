<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'ecobags', 3308);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Khalti API Credentials (Replace with your actual test/live keys)

define('KHALTI_PUBLIC_KEY', '4f778eab4d57477a8e1d80406fbbd4ef'); 
define('KHALTI_SECRET_KEY', '2c27d1faefe14e86a4342b8128994d41'); 
define('KHALTI_VERIFY_URL', 'https://dev.khalti.com/api/v2/payment/verify/');

define('BASE_URL', 'http://localhost/ecommerce/'); // Adjust this to your project folder URL
?>
