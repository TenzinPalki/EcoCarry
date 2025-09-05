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

// Handle month filter from GET or default to current month
$selectedMonth = $_GET['month'] ?? date('Y-m'); // Format: YYYY-MM

// Parse start and end date for filtering
$startDate = $selectedMonth . '-01';
$endDate = date("Y-m-t", strtotime($startDate)); // last day of month

// Prepare filters for SQL
$filterCondition = "WHERE created_at BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";

// Get total revenue for filtered month
$revenueResult = $conn->query("SELECT SUM(total_amount) AS total_revenue FROM orders $filterCondition");
$revenue = $revenueResult->fetch_assoc()['total_revenue'] ?? 0;

// Total orders count for filtered month
$orderCountResult = $conn->query("SELECT COUNT(*) AS total_orders FROM orders $filterCondition");
$totalOrders = $orderCountResult->fetch_assoc()['total_orders'] ?? 0;

// Total customers count for filtered month
$customerCountResult = $conn->query("SELECT COUNT(DISTINCT user_id) AS total_customers FROM orders $filterCondition");
$totalCustomers = $customerCountResult->fetch_assoc()['total_customers'] ?? 0;

// Daily sales for the selected month
$dailySales = $conn->query("SELECT DATE(created_at) AS date, SUM(total_amount) AS total 
                             FROM orders $filterCondition
                             GROUP BY DATE(created_at) ORDER BY date ASC");
$dailySalesData = [];
while ($row = $dailySales->fetch_assoc()) {
    $dailySalesData[] = $row;
}

// Breakdown by product
$productBreakdown = $conn->query("
    SELECT p.name, SUM(op.quantity * op.price) AS revenue, SUM(op.quantity) AS units_sold
    FROM orders o
    JOIN order_products op ON o.id = op.order_id
    JOIN products p ON p.id = op.product_id
    $filterCondition
    GROUP BY p.id, p.name
    ORDER BY revenue DESC
");

// Breakdown by category
$categoryBreakdown = $conn->query("
    SELECT c.name AS category_name, SUM(op.quantity * op.price) AS revenue, SUM(op.quantity) AS units_sold
    FROM orders o
    JOIN order_products op ON o.id = op.order_id
    JOIN products p ON p.id = op.product_id
    JOIN categories c ON p.category_id = c.id
    $filterCondition
    GROUP BY c.id, c.name
    ORDER BY revenue DESC
");

// Get last 12 months for dropdown selection
$months = [];
for ($i = 0; $i < 12; $i++) {
    $m = date('Y-m', strtotime("-$i month"));
    $months[] = $m;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Sales Analytics | Eco Carry</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7f3;
      margin: 0;
      padding: 0;
      color: #2d4b36;
    }
    nav > div:first-child strong {
  font-size: 1.8rem;
  font-weight: 900;
  letter-spacing: 1.5px;
}

    nav {
      background-color: #2d4b36;
      color: white;
      padding: 25px 40px; /* Increased height */
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      margin-left: 20px;
      background: #4caf50;
      padding: 10px 15px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }
    nav a:hover {
      background-color: #3b873f;
    }
    .container {
      max-width: 1100px;
      margin: 30px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    /* UPDATED .stats CSS to keep all stats in one line */
    .stats {
      display: flex;
      justify-content: space-between;
      margin-bottom: 40px;
      gap: 20px;
      flex-wrap: nowrap; /* prevent wrapping */
    }
    .stat-card {
      flex: 1;
      background: #e6f4ec;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .stat-card h3 {
      font-size: 1.5rem;
      margin-bottom: 10px;
    }
    .stat-card p {
      font-size: 1.2rem;
      font-weight: bold;
      color: #1b5e20;
    }
    canvas {
      max-width: 100%;
      margin-bottom: 40px;
    }
    form.filter-form {
      max-width: 300px;
      margin: 0 auto 40px auto;
      display: flex;
      justify-content: center;
      gap: 10px;
    }
    select {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    button {
      padding: 8px 15px;
      background-color: #4caf50;
      border: none;
      color: white;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #3b873f;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 40px;
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #e6f4ec;
      color: #2d4b36;
    }
    caption {
      caption-side: top;
      font-weight: bold;
      font-size: 1.3rem;
      margin-bottom: 10px;
      color: #2d4b36;
    }
    @media (max-width: 700px) {
      .stats {
        flex-wrap: wrap;
      }
      .stat-card {
        flex: 1 1 100%;
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
  <nav>
    <div><strong>Eco Carry</strong></div>
    <div>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="home.php">Home</a>
    </div>
  </nav>

  <div class="container">
    <h2>Sales Analytics Overview</h2>

    <!-- Month filter -->
    <form method="GET" class="filter-form" action="">
      <label for="month" style="margin-right:10px; font-weight:bold; color:#2d4b36;">Select Month:</label>
      <select id="month" name="month" onchange="this.form.submit()">
        <?php foreach ($months as $month): ?>
          <option value="<?= $month ?>" <?= $month === $selectedMonth ? 'selected' : '' ?>>
            <?= date('F Y', strtotime($month . '-01')) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <noscript><button type="submit">Filter</button></noscript>
    </form>

    <div class="stats">
      <div class="stat-card">
        <h3>Total Revenue</h3>
        <p>Rs. <?= number_format($revenue, 2); ?></p>
      </div>
      <div class="stat-card">
        <h3>Total Orders</h3>
        <p><?= $totalOrders; ?></p>
      </div>
      <div class="stat-card">
        <h3>Total Customers</h3>
        <p><?= $totalCustomers; ?></p>
      </div>
    </div>

    <canvas id="salesChart" height="100"></canvas>

    <!-- Product Breakdown -->
    <table>
      <caption>Revenue by Product (<?= date('F Y', strtotime($selectedMonth . '-01')) ?>)</caption>
      <thead>
        <tr>
          <th>Product Name</th>
          <th>Units Sold</th>
          <th>Revenue (Rs.)</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($productBreakdown->num_rows > 0): ?>
          <?php while ($row = $productBreakdown->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['name']); ?></td>
              <td><?= intval($row['units_sold']); ?></td>
              <td>Rs. <?= number_format($row['revenue'], 2); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3" style="text-align:center;">No data available for this month.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <!-- Category Breakdown -->
    <table>
      <caption>Revenue by Category (<?= date('F Y', strtotime($selectedMonth . '-01')) ?>)</caption>
      <thead>
        <tr>
          <th>Category Name</th>
          <th>Units Sold</th>
          <th>Revenue (Rs.)</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($categoryBreakdown->num_rows > 0): ?>
          <?php while ($row = $categoryBreakdown->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['category_name']); ?></td>
              <td><?= intval($row['units_sold']); ?></td>
              <td>Rs. <?= number_format($row['revenue'], 2); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3" style="text-align:center;">No data available for this month.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

  </div>

  <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: [
          <?php foreach ($dailySalesData as $day) echo "'" . $day['date'] . "',"; ?>
        ],
        datasets: [{
          label: 'Revenue (Rs)',
          data: [
            <?php foreach ($dailySalesData as $day) echo $day['total'] . ","; ?>
          ],
          backgroundColor: 'rgba(76, 175, 80, 0.2)',
          borderColor: '#2d4b36',
          borderWidth: 2,
          tension: 0.3,
          fill: true
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true
          }
        },
        plugins: {
          legend: {
            labels: {
              color: '#2d4b36',
              font: { weight: 'bold', size: 14 }
            }
          }
        }
      }
    });
  </script>
</body>
</html>
