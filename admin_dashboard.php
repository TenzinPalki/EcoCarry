<?php
session_start();
$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
  die("DB Connection Failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | Eco Carry</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f7f3;
    }
    .header {
      background: #2d4b36;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .header h1 {
      margin: 0;
    }
    .logout-btn {
      background: #e53935;
      border: none;
      padding: 10px 18px;
      color: white;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }
    .container {
      padding: 30px;
      max-width: 1100px;
      margin: auto;
    }
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }
    .card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-4px);
    }
    .card i {
      font-size: 2rem;
      color: #2d4b36;
      margin-bottom: 10px;
    }
    .card h3 {
      margin: 0 0 10px;
    }
    .card p {
      color: #444;
      font-size: 0.95rem;
    }
    .card a {
      text-decoration: none;
      color: #2d4b36;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="header">
  <h1>Eco Carry Admin</h1>
  <form method="post" action="logout.php">
    <button class="logout-btn" type="submit">Logout</button>
  </form>
</div>

<div class="container">
  <h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>
  <div class="card-grid">
    <div class="card">
      <i class="fas fa-users"></i>
      <h3><a href="admin_users.php">Manage Users</a></h3>
      <p>View and manage user roles and permissions.</p>
    </div>
    <div class="card">
      <i class="fas fa-box-open"></i>
      <h3><a href="admin_products.php">Manage Products</a></h3>
      <p>Add, update or remove eco-friendly products.</p>
    </div>
    <div class="card">
      <i class="fas fa-shopping-cart"></i>
      <h3><a href="admin_orders.php">Orders</a></h3>
      <p>Track and update customer orders.</p>
    </div>
    <div class="card">
      <i class="fas fa-chart-line"></i>
      <h3><a href="admin_analytics.php">Sales Analytics</a></h3>
      <p>Monitor revenue and customer behavior.</p>
    </div>
    
    <div class="card">
      <i class="fas fa-headset"></i>
      <h3><a href="admin_support.php">Customer Support</a></h3>
      <p>View and reply to user messages.</p>
    </div>
  </div>
</div>

</body>
</html>
