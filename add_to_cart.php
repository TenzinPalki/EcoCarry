<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user']['id'];
$product_id = intval($_POST['product_id']);
$quantity = max(1, intval($_POST['quantity']));

// Check if item already in cart
$check = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
  // Update quantity if already exists
  $update = $conn->prepare("UPDATE cart SET quantity = quantity + ?, updated_at = NOW() WHERE user_id = ? AND product_id = ?");
  $update->bind_param("iii", $quantity, $user_id, $product_id);
  $update->execute();
  $update->close();
} else {
  // Insert new cart item
  $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
  $insert->bind_param("iii", $user_id, $product_id, $quantity);
  $insert->execute();
  $insert->close();
}

$check->close();
$conn->close();

header("Location: cart.php");
exit();
?>
