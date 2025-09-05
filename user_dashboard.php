<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Fetch cart count for the icon
$cart_result = $conn->query("SELECT SUM(quantity) as cart_count FROM cart WHERE user_id = '$user_id'");
$cart_count = ($cart_result->fetch_assoc()['cart_count']) ?? 0;

// Fetch user orders
$orderResult = $conn->query("SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard | Eco Carry</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f3; margin: 0; padding: 0; }

/* Header & Navbar */
header {
  background-color: #2d4b36;
  color: white;
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}
nav {
  display: flex;
  align-items: center;
  gap: 10px;
}

/* Cart Icon */
.cart-icon {
  position: relative;
  width: 45px;
  height: 45px;
  background-color: white;
  color: #4caf50;
  border-radius: 50%;
  font-size: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  text-decoration: none;
}

.cart-icon::after {
  content: "<?php echo $cart_count; ?>";
  position: absolute;
  top: -6px;
  right: -6px;
  background: red;
  color: white;
  font-size: 13px;
  font-weight: bold;
  padding: 3px 6px;
  border-radius: 50%;
  border: 2px solid white;
}

/* Profile Button */
.myProfileButton {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 10px 16px;
  background-color: #66bb6a;
  color: white;
  font-weight: 600;
  border-radius: 6px;
  text-decoration: none;
  transition: background-color 0.3s ease;
}
.myProfileButton:hover {
  background-color: #4caf50;
}

/* Logout Button */
.logout-btn {
  background-color: #e53935;
  color: white;
  padding: 12px 20px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

/* Main Section */
.main-section { padding: 30px; text-align: center; }

/* Category Grid */
.category-grid {
  display: flex;
  justify-content: center;
  gap: 30px;
  flex-wrap: wrap;
  margin-top: 30px;
}
.category-box {
  width: 250px;
  padding: 10px;
  background-color: #fff;
  border: 2px solid #66bb6a;
  border-radius: 12px;
  text-align: center;
  text-decoration: none;
  color: #2d4b36;
  transition: 0.3s;
}
.category-box:hover { background-color: #66bb6a; color: white; }
.category-box img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }

/* Orders Table */
.orders-section { margin-top: 60px; }
table { width: 90%; margin: 20px auto; border-collapse: collapse; }
table, th, td { border: 1px solid #ccc; }
th, td { padding: 12px; text-align: center; }
th { background-color: #2d4b36; color: white; }
</style>
</head>
<body>

<header>
  <h2 style="margin: 0;">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name'] ?? 'User'); ?> 👋</h2>
  <nav>
    <a href="cart.php" class="cart-icon"><i class="fas fa-shopping-cart"></i></a>
    <a href="profile.php" class="myProfileButton"><i class="fas fa-user"></i> My Profile</a>
    <form method="POST" action="logout.php" style="display:inline;">
      <button type="submit" class="logout-btn">Logout</button>
    </form>
  </nav>
</header>

<div class="main-section">
  <h3>Shop by Category</h3>
  <div class="category-grid">
    <a class="category-box" href="category.php?cat=Graphic%20&%20Canvas">
      <img src="images/Earthgraphic.jpeg" alt="Graphic Bag">
      <p>Graphic & Canvas</p>
    </a>
    <a class="category-box" href="category.php?cat=Backpack">
      <img src="images/handmade himalayan bagpack.jpeg" alt="Backpack">
      <p>Backpack</p>
    </a>
    <a class="category-box" href="category.php?cat=Sling">
      <img src="images/jutecrossbody.jpeg" alt="Sling Bag">
      <p>Sling Bag</p>
    </a>
    <a class="category-box" href="category.php?cat=Pouches">
      <img src="images/Beige Makeup Bag.jpeg" alt="Pouches">
      <p>Pouches</p>
    </a>
  </div>

  <div class="orders-section">
    <h3>Your Previous Orders</h3>
    <table>
      <tr>
        <th>Order ID</th>
        <th>Full Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Total Amount</th>
        <th>Payment Method</th>

        <th>Status</th>
        <th>Order Date</th>
      </tr>
      <?php
      if ($orderResult->num_rows > 0) {
          while ($order = $orderResult->fetch_assoc()) {
              echo "<tr>
                      <td>{$order['order_id']}</td>
                      <td>{$order['full_name']}</td>
                      <td>{$order['phone']}</td>
                      <td>{$order['email']}</td>
                      <td>{$order['address']}</td>
                      <td>Rs. " . number_format($order['total_amount'], 2) . "</td>
                      <td>{$order['payment_method']}</td>
              
                      <td>{$order['status']}</td>
                      <td>{$order['created_at']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='10'>No orders found.</td></tr>";
      }
      ?>
    </table>
  </div>
</div>

</body>
</html>
