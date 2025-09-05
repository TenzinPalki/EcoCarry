<?php
session_start();

// Only allow admins
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "ecobags");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['product_name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock_quantity']);
    $category_id = intval($_POST['category_id']);
    $description = $conn->real_escape_string($_POST['description']);

    // Handle image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['product_image']['tmp_name'];
        $fileName = $_FILES['product_image']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedExtensions)) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imagePath = $destPath;

                $stmt = $conn->prepare("INSERT INTO products (product_name, price, stock_quantity, category_id, image_url, description, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
                $stmt->bind_param("sdiiss", $name, $price, $stock, $category_id, $imagePath, $description);

                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: admin_products.php");
                    exit();
                } else {
                    $message = "Database error: " . $stmt->error;
                    $stmt->close();
                    unlink($destPath);
                }
            } else {
                $message = "Error moving uploaded file.";
            }
        } else {
            $message = "Invalid file type. Only JPG, JPEG, PNG, and GIF allowed.";
        }
    } else {
        $message = "Please upload a product image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Product | Eco Carry Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7f3;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 700px;
      background: white;
      margin: 50px auto;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }
    h2 {
      color: #2d4b36;
      margin-bottom: 20px;
    }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      box-sizing: border-box;
    }
    label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
      color: #2d4b36;
    }
    .submit-btn {
      background: #2e7d32;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .submit-btn:hover {
      background: #256629;
    }
    .message {
      color: red;
      font-weight: 500;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Add New Product</h2>
  <?php if ($message): ?>
    <p class="message"><?php echo htmlspecialchars($message); ?></p>
  <?php endif; ?>
  <form action="" method="post" enctype="multipart/form-data">
    <label for="product_name">Product Name</label>
    <input type="text" name="product_name" id="product_name" required />

    <label for="price">Price (Rs.)</label>
    <input type="number" name="price" id="price" step="0.01" min="0" required />

    <label for="stock_quantity">Stock Quantity</label>
    <input type="number" name="stock_quantity" id="stock_quantity" min="0" required />

    <label for="category_id">Category ID</label>
    <input type="number" name="category_id" id="category_id" min="1" required />

    <label for="description">Description</label>
    <textarea name="description" id="description" rows="5" required></textarea>

    <label for="product_image">Product Image</label>
    <input type="file" name="product_image" id="product_image" accept=".jpg,.jpeg,.png,.gif" required />

    <button type="submit" class="submit-btn">Add Product</button>
  </form>
</div>

</body>
</html>
