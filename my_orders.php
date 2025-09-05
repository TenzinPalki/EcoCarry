<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit();
}
$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user']['id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Orders | Eco Carry</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7f3;
      margin: 0;
    }
    nav {
      background: #2d4b36;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      font-size: 1.4rem;
    }
    .container {
      padding: 40px;
      max-width: 900px;
      margin: auto;
    }
    h2 {
      text-align: center;
      color: #2d4b36;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 14px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #e0ece5;
    }
  </style>
</head>
<body>
<nav>
  <a href="category.php">Eco Carry</a>
  <a href="category.php">Home</a>
</nav>

<div class="container">
  <h2>My Orders</h2>

  <table>
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Placed On</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $orders->fetch_assoc()): ?>
      <tr>
        <td>#<?php echo $row['order_id']; ?></td>
        <td>Rs. <?php echo number_format($row['total_amount'], 2); ?></td>
        <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
        <td><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
