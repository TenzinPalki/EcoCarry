<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
if ($search !== '') {
  $orders = $conn->query("SELECT * FROM orders 
                          WHERE full_name LIKE '%$search%' 
                          OR email LIKE '%$search%' 
                          OR phone LIKE '%$search%'
                          ORDER BY created_at DESC");
} else {
  $orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status = '$status' WHERE order_id = $order_id");
    echo "updated";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Orders | Eco Carry</title>
  <style>
    :root {
      --primary: #2d4b36;
      --accent: #4caf50;
      --bg: #f4f7f3;
      --white: #ffffff;
      --light-green: #e6f4ec;
      --highlight: #d0f0d0;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bg);
      margin: 0;
      color: var(--primary);
    }
    nav {
      background: var(--primary);
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .nav-left a {
      font-size: 1.8rem;
      font-weight: bold;
      color: white;
      text-decoration: none;
    }
    .nav-right a {
      text-decoration: none;
      background: var(--accent);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      margin-left: 15px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .nav-right a:hover {
      background: #388e3c;
    }
    .container {
      max-width: 1200px;
      margin: 30px auto;
      background: var(--white);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 20px;
    }
    form {
      text-align: center;
      margin-bottom: 25px;
    }
    form input[type="text"] {
      padding: 10px 15px;
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }
    form button {
      padding: 10px 20px;
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      margin-left: 10px;
    }
    .order-block {
      margin-bottom: 50px;
      border: 1px solid #ccc;
      padding: 20px;
      border-radius: 10px;
      background: var(--light-green);
    }
    .customer-details-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
    }
    .customer-details-grid div {
      background: #fff;
      padding: 10px 15px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      font-size: 0.95rem;
    }
    .customer-details-grid div strong {
      display: block;
      font-weight: 600;
      margin-bottom: 4px;
      color: #1b5e20;
    }
    .order-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    .order-table th, .order-table td {
      border: 1px solid #ccc;
      padding: 12px 10px;
      text-align: center;
    }
    .order-table th {
      background-color: var(--primary);
      color: white;
    }
    .order-table tr:hover {
      background-color: var(--highlight);
    }
    .product-image {
      width: 60px;
      height: auto;
      border-radius: 6px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    select.status-select {
      padding: 6px 10px;
      border-radius: 6px;
      font-weight: 600;
      color: var(--primary);
      background: white;
      border: 1px solid var(--primary);
    }
    .total-amount {
      text-align: right;
      font-weight: bold;
      margin-top: 10px;
      font-size: 1.1rem;
      color: #2e7d32;
    }
  </style>
</head>
<body>

<nav>
  <div class="nav-left">
    <a href="category.php">Eco Carry</a>
  </div>
  <div class="nav-right">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="home.php">Home</a>
  </div>
</nav>

<div class="container">
  <h2>All Customer Orders</h2>

  <form method="get">
    <input 
      type="text" 
      name="search" 
      placeholder="Search by name, email or phone..." 
      value="<?php echo htmlspecialchars($search); ?>"
    />
    <button type="submit">Search</button>
  </form>

  <?php while ($order = $orders->fetch_assoc()): ?>
    <div class="order-block">
      <div class="customer-details-grid">
        <div><strong>Order ID</strong>#<?php echo $order['order_id']; ?></div>
        <div><strong>User ID</strong><?php echo $order['user_id']; ?></div>
        <div><strong>Order Date</strong><?php echo date("M d, Y h:i A", strtotime($order['created_at'])); ?></div>
        <div><strong>Status</strong>
          <select class="status-select" onchange="updateStatus(<?php echo $order['order_id']; ?>, this.value)">
            <?php
              $statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled','Paid'];
              foreach ($statuses as $status) {
                $selected = ($order['status'] === $status) ? 'selected' : '';
                echo "<option value='$status' $selected>$status</option>";
              }
            ?>
          </select>
        </div>
        <div><strong>Full Name</strong><?php echo htmlspecialchars($order['full_name']); ?></div>
        <div><strong>Email</strong><?php echo htmlspecialchars($order['email']); ?></div>
        <div><strong>Phone</strong><?php echo htmlspecialchars($order['phone']); ?></div>
        <div><strong>Payment</strong><?php echo htmlspecialchars($order['payment_method']); ?></div>
        <div style="grid-column: span 2;"><strong>Address</strong><?php echo nl2br(htmlspecialchars($order['address'])); ?></div>
      </div>

      <?php
        $oid = $order['order_id'];
        $items = $conn->query("SELECT oi.*, p.product_name, p.image_url 
                               FROM order_items oi
                               JOIN products p ON oi.product_id = p.product_id
                               WHERE oi.order_id = $oid");
      ?>

      <table class="order-table">
        <thead>
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price (Rs.)</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
              <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="product-image" alt="product"></td>
              <td><?php echo htmlspecialchars($item['product_name']); ?></td>
              <td><?php echo number_format($item['price'], 2); ?></td>
              <td><?php echo $item['quantity']; ?></td>
              <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

      <div class="total-amount">
        Total: Rs. <?php echo number_format($order['total_amount'], 2); ?>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<script>
  function updateStatus(orderId, status) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "admin_orders.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.send(`order_id=${orderId}&status=${status}`);
    xhr.onload = function () {
      if (xhr.status === 200) {
        alert("Status updated successfully!");
      } else {
        alert("Failed to update.");
      }
    };
  }
</script>

</body>
</html>



