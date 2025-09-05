<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
  die("DB connection failed: " . $conn->connect_error);
}

// Handle delete
if (isset($_GET['delete'])) {
  $delete_id = intval($_GET['delete']);
  $conn->query("DELETE FROM products WHERE product_id = $delete_id");
  header("Location: admin_products.php");
  exit();
}

// Fetch products
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Products | Eco Carry Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7f3;
    }

    .header {
      background-color: #2d4b36;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header a {
      color: white;
      text-decoration: none;
      font-weight: 500;
    }

    .container {
      max-width: 1200px;
      margin: 30px auto;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
    }

    h2 {
      margin-bottom: 20px;
      color: #2d4b36;
    }

    .add-btn {
      background-color: #2e7d32;
      color: white;
      padding: 10px 16px;
      font-size: 0.95rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      margin-bottom: 20px;
    }

    .add-btn:hover {
      background-color: #256629;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 14px 10px;
      text-align: center;
      border-bottom: 1px solid #ccc;
    }

    th {
      background-color: #e0e0e0;
    }

    img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 6px;
    }

    .btn-edit, .btn-delete {
      padding: 6px 12px;
      font-size: 0.9rem;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      border: none;
      text-decoration: none;
      color: white;
    }

    .btn-edit {
      background-color: #4caf50;
    }

    .btn-edit:hover {
      background-color: #388e3c;
    }

    .btn-delete {
      background-color: #c62828;
    }

    .btn-delete:hover {
      background-color: #a10f0f;
    }

    .stock {
      font-weight: bold;
      color: #2d4b36;
    }

    .cat-id {
      background: #d0e6d1;
      color: #2d4b36;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.85rem;
      display: inline-block;
    }

    .timestamp {
      font-size: 0.8rem;
      color: #777;
    }
  </style>
</head>
<body>

<div class="header">
  <h1>Manage Products</h1>
  <a href="admin_dashboard.php">← Back to Dashboard</a>
</div>

<div class="container">
  <h2>All Products</h2>
  <a href="add_product.php" class="add-btn"><i class="fa fa-plus"></i> Add New Product</a>

  <table>
    <thead>
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Price (Rs.)</th>
        <th>Stock</th>
        <th>Category ID</th>
        <th>Created</th>
        <th>Updated</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt=""></td>
          <td><?php echo htmlspecialchars($row['product_name']); ?></td>
          <td>Rs. <?php echo number_format($row['price'], 2); ?></td>
          <td class="stock"><?php echo $row['stock_quantity']; ?></td>
          <td><span class="cat-id"><?php echo $row['category_id']; ?></span></td>
          <td><span class="timestamp"><?php echo $row['created_at']; ?></span></td>
          <td><span class="timestamp"><?php echo $row['updated_at']; ?></span></td>
          <td>
            <a class="btn-edit" href="edit_product.php?id=<?php echo $row['product_id']; ?>">Edit</a>
            <a class="btn-delete" href="?delete=<?php echo $row['product_id']; ?>" onclick="return confirm('Are you sure to delete this product?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
