<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Fetch cart items
$cart_query = "SELECT c.product_id, p.product_name, p.price, p.image_url, c.quantity
               FROM cart c
               JOIN products p ON c.product_id = p.product_id
               WHERE c.user_id = '$user_id'";
$cart_result = mysqli_query($conn, $cart_query);

$cart_items = [];
$total_amount = 0;
while ($row = mysqli_fetch_assoc($cart_result)) {
    $cart_items[] = $row;
    $total_amount += $row['price'] * $row['quantity'];
}

// Redirect if cart is empty
if (count($cart_items) == 0) {
    $_SESSION['cart_empty'] = "Your cart is empty.";
    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    // Insert order
    $order_query = "INSERT INTO orders
                    (user_id, total_amount, created_at, full_name, phone, email, address, payment_method, status)
                    VALUES ('$user_id', '$total_amount', NOW(), '$full_name', '$phone', '$email', '$address', '$payment_method', 'pending')";

    if (mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn);
        $_SESSION['order_id'] = $order_id;

        // Insert order items
        foreach ($cart_items as $item) {
            $insert_item_query = "INSERT INTO order_items (order_id, product_id, product_price, quantity)
                                  VALUES ('$order_id', '{$item['product_id']}', '{$item['price']}', '{$item['quantity']}')";
            mysqli_query($conn, $insert_item_query);
        }

        // Clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

        // Redirect
        if ($payment_method === 'Khalti') {
            header("Location: khalti-payment.php?order_id=$order_id&amount=$total_amount");
            exit();
        } else {
            $_SESSION['order_success'] = "Order placed successfully!";
            header("Location: order_confirmation.php");
            exit();
        }
    } else {
        die("Database Error: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Eco Carry</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f7f3;
    margin: 0;
    padding: 0;
}
nav {
    background-color: #2d4b36;
    padding: 20px 40px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.nav-left a { color: white; font-weight: bold; text-decoration: none; font-size: 1.6rem; }
.nav-right a { color: white; text-decoration: none; margin-left: 25px; font-size: 1.1rem; font-weight: 600; }
.checkout-container {
    max-width: 900px;
    margin: 40px auto;
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
h2 { text-align: center; color: #2d4b36; margin-bottom: 20px; }
.cart-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
.cart-table th, .cart-table td { padding: 12px; text-align: center; border-bottom: 1px solid #e0e0e0; }
.cart-table th { background-color: #e0ece5; color: #2d4b36; }
.cart-table img { width: 80px; height: auto; border-radius: 6px; }
.total { text-align: right; font-size: 1.5rem; font-weight: bold; color: #2e7d32; margin-bottom: 20px; }
.checkout-form input, .checkout-form textarea { width: 100%; padding: 10px; margin: 6px 0; border-radius: 6px; border: 1px solid #ccc; font-size: 1rem; }
.payment-method { margin: 15px 0; font-size: 1.1rem; }
.payment-method input { margin-right: 10px; }
.place-order-btn { width: 100%; padding: 14px 0; font-size: 1.2rem; background-color: #2e7d32; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
.place-order-btn:hover { background-color: #27632a; }
</style>
</head>
<body>

<nav>
<div class="nav-left"><a href="category.php">Eco Carry</a></div>
<div class="nav-right">
    <a href="category.php">Home</a>
    <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i><span><?php echo count($cart_items); ?></span></a>
</div>
</nav>

<div class="checkout-container">
<h2>Checkout</h2>

<table class="cart-table">
<thead>
<tr>
    <th>Image</th>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach($cart_items as $item):
    $subtotal = $item['price'] * $item['quantity'];
?>
<tr>
    <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="Product"></td>
    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
    <td>Rs. <?php echo number_format($item['price'],2); ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>Rs. <?php echo number_format($subtotal,2); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<div class="total">Total Amount: Rs. <?php echo number_format($total_amount,2); ?></div>

<form method="post" class="checkout-form">
<input type="text" name="full_name" placeholder="Full Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="email" name="email" placeholder="Email Address" required>
<textarea name="address" placeholder="Shipping Address" rows="3" required></textarea>

<div class="payment-method">
    <label><input type="radio" name="payment_method" value="COD" required> Cash on Delivery</label><br>
    <label><input type="radio" name="payment_method" value="Khalti" required> Khalti</label>
</div>
<button type="submit" class="place-order-btn">Place Order</button>
</form>
</div>

</body>
</html>
