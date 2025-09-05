<?php
session_start();
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Get order ID from URL
$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    die("Invalid order ID.");
}

// Fetch order details from orders table
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id=? AND user_id=?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmation</title>
<style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
    .container { max-width: 800px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #4CAF50; }
    .order-info { margin-top: 20px; }
    .order-info p { margin: 6px 0; }
    .btn { display: inline-block; padding: 10px 20px; margin-top: 20px; background: #4CAF50; color: #fff; text-decoration: none; border-radius: 5px; }
    .btn:hover { background: #45a049; }
</style>
</head>
<body>
<div class="container">
    <h2>Order Confirmation</h2>

    <div class="order-info">
        <p><strong>Order ID:</strong> <?= htmlspecialchars($order['order_id']); ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($order['status']); ?></p>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']); ?></p>
        <p><strong>Order Date:</strong> <?= htmlspecialchars($order['created_at']); ?></p>
        <p><strong>Total Amount:</strong> Rs. <?= number_format($order['total_amount'], 2); ?></p>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($order['full_name']); ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']); ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($order['email']); ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($order['address']); ?></p>
        <?php if(!empty($order['transaction_id'])): ?>
            <p><strong>Transaction ID:</strong> <?= htmlspecialchars($order['transaction_id']); ?></p>
        <?php endif; ?>
    </div>

    <a class="btn" href="user_dashboard.php">Continue Shopping</a>
</div>
</body>
</html>
