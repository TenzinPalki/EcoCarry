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

// Handle quantity update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_qty'])) {
  $cart_id = intval($_POST['cart_id']);
  $quantity = max(1, intval($_POST['quantity']));
  $stmt = $conn->prepare("UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ? AND user_id = ?");
  $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
  $stmt->execute();
  $stmt->close();
}

// Fetch cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, p.product_name, p.price, p.image_url, c.quantity
                        FROM cart c
                        JOIN products p ON c.product_id = p.product_id
                        WHERE c.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart | Eco Carry</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
    .nav-left a {
      color: white;
      font-weight: bold;
      text-decoration: none;
      font-size: 1.6rem;
    }
    .nav-right a {
      color: white;
      text-decoration: none;
      margin-left: 25px;
      font-size: 1.1rem;
      font-weight: 600;
    }
    .cart-icon {
      position: relative;
      font-size: 1.5rem;
      color: white;
    }
    .cart-icon span {
      position: absolute;
      top: -10px;
      right: -15px;
      background: #e91e63;
      color: white;
      border-radius: 50%;
      padding: 2px 6px;
      font-size: 0.8rem;
      font-weight: bold;
    }
    .cart-container {
      padding: 40px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
    th, td {
      padding: 16px;
      text-align: center;
      border-bottom: 1px solid #e0e0e0;
    }
    th {
      background-color: #e0ece5;
      color: #2d4b36;
      font-size: 1rem;
    }
    td img {
      width: 80px;
      height: auto;
      border-radius: 8px;
    }
    .qty-form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
    }
    .qty-form input {
      width: 40px;
      text-align: center;
      font-size: 1rem;
    }
    .qty-form button {
      padding: 4px 10px;
      background: #2d4b36;
      border: none;
      color: white;
      font-size: 1rem;
      border-radius: 4px;
      cursor: pointer;
    }
    .remove-btn {
      background-color: #e53935;
      border: none;
      padding: 6px 12px;
      color: white;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }
    .total {
      margin-top: 20px;
      text-align: right;
      font-size: 1.5rem;
      font-weight: bold;
      color: #2e7d32;
    }
    .checkout-btn {
      display: block;
      margin: 30px auto;
      background-color: #2e7d32;
      color: white;
      padding: 14px 32px;
      font-size: 1.2rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-left">
    <a href="category.php">Eco Carry</a>
  </div>
  <div class="nav-right">
    <a href="category.php">Home</a>
    <a href="cart.php" class="cart-icon">
      <i class="fas fa-shopping-cart"></i>
      <span><?php echo count($cart_items); ?></span>
    </a>
  </div>
</nav>

<div class="cart-container">
  <?php
  $total = 0;
  if (count($cart_items) > 0):
  ?>
  <table>
    <thead>
      <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($cart_items as $item): 
      $subtotal = $item['price'] * $item['quantity'];
      $total += $subtotal;
    ?>
      <tr>
        <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="Product Image"></td>
        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
        <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
        <td>
          <form method="post" class="qty-form">
            <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
            <button type="submit" name="update_qty" onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1)">-</button>
            <input type="text" name="quantity" value="<?php echo $item['quantity']; ?>" readonly>
            <button type="submit" name="update_qty" onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1">+</button>
          </form>
        </td>
        <td>Rs. <?php echo number_format($subtotal, 2); ?></td>
        <td>
          <form method="post" action="remove_from_cart.php" onsubmit="return confirm('Are you sure you want to remove this item?');">
            <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
            <button type="submit" class="remove-btn">Remove</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="total">Total: Rs. <?php echo number_format($total, 2); ?></div>
  <a href="checkout.php"><button class="checkout-btn">Proceed to Checkout</button></a>
  <?php else: ?>
    <p>Your cart is currently empty.</p>
  <?php endif; ?>
</div>

</body>
</html>
