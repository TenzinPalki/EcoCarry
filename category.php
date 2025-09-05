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

// Fetch all categories for navbar links

$cat_result = $conn->query("SELECT * FROM categories ORDER BY category_id ASC");



// Get optional filter category id from URL
$filter_cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;

if ($filter_cat_id > 0) {
  // Get products for specific category
  $stmt = $conn->prepare("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.category_id WHERE p.category_id = ? ORDER BY p.product_name ASC");
  $stmt->bind_param("i", $filter_cat_id);
  $stmt->execute();
  $result = $stmt->get_result();

  // Get current category name for heading
  $current_cat = $conn->prepare("SELECT category_name FROM categories WHERE category_id = ?");
  $current_cat->bind_param("i", $filter_cat_id);
  $current_cat->execute();
  $cat_name_result = $current_cat->get_result();
  $cat_name_row = $cat_name_result->fetch_assoc();
  $category_name = $cat_name_row ? $cat_name_row['category_name'] : "Category";
} else {
  // No filter: get all products with category names
  $result = $conn->query("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.category_id ORDER BY c.category_name ASC, p.product_name ASC");
  $category_name = "All Products";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($category_name); ?> | Eco Carry</title>
  <style>
    /* Navbar styles */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0; padding: 0;
      background: #f4f7f3;
      color: #2d4b36;
    }
    nav {
      background-color: #2d4b36;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 25px 30px;
      flex-wrap: wrap;
      gap: 10px;
      position: sticky;
      top: 0;
      z-index: 1000;

    }
    nav .logo {
      color: white;
      font-weight: 700;
      font-size: 1.7rem;
      text-decoration: none;
    }
    nav .nav-links {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      align-items: center;
      flex-grow: 1;
      justify-content: center;
    }
    nav .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }
    nav .nav-links a:hover {
      background-color: #3c6844;
    }
    nav .search-bar {
      flex-grow: 0;
    }
    nav .search-bar input {
      padding: 6px 10px;
      border-radius: 6px;
      border: none;
      outline: none;
      font-size: 1rem;
      min-width: 200px;
    }

    /* Container and heading */
    .container {
      max-width: 1200px;
      margin: 30px auto 50px;
      padding: 0 20px;
    }
    h2.category-title {
      margin-bottom: 20px;
      font-weight: 700;
      font-size: 2rem;
      color: #2d4b36;
    }

    /* Product grid */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
      gap: 25px;
    }
    .product-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06);
      overflow: hidden;
      text-decoration: none;
      color: #2d4b36;
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.3s ease;
    }
    .product-card:hover {
      box-shadow: 0 5px 25px rgba(0,0,0,0.15);
    }
    .product-card img {
      width: 100%;
      height: 280px;
      object-fit: cover;
      border-bottom: 1px solid #eee;
    }
    .product-info {
      padding: 15px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .product-info h4 {
      margin: 10px 0 8px;
      font-size: 1.2rem;
    }
    .product-info .category-name {
      font-size: 0.85rem;
      color: #666;
      margin-bottom: 8px;
    }
    .product-info .price {
      font-weight: bold;
      color: #1b5e20;
      font-size: 1rem;
    }
  </style>
</head>
<body>

<nav>
  <a href="category.php" class="logo">Eco Carry</a>
  <div class="nav-links">
  <a href="user_dashboard.php">Dashboard</a>
    <a href="category.php">Home</a>
    <?php while ($cat = $cat_result->fetch_assoc()): ?>
      <a href="category.php?cat_id=<?php echo $cat['category_id']; ?>">
        <?php echo htmlspecialchars($cat['category_name']); ?>
      </a>
    <?php endwhile; ?>
  </div>
  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search products..." />
  </div>
</nav>

<div class="container">
 

  <!-- Header row: title on left, sort on right -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap;">
  <h2 class="category-title" style="margin: 0;"><?php echo htmlspecialchars($category_name); ?></h2>
  
  <div style="display: flex; align-items: center; gap: 10px;">
    <label for="sortSelect" style="font-weight: 600; color: #2d4b36;">Sort by:</label>
    <select id="sortSelect" 
      style="padding: 6px 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 1rem;">
      <option value="">-- Select --</option>
      <option value="name-asc">Name: A to Z</option>
      <option value="name-desc">Name: Z to A</option>
      <option value="price-asc">Price: Low to High</option>
      <option value="price-desc">Price: High to Low</option>
    </select>
  </div>
</div>


  <div class="product-grid" id="productGrid">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <a href="product_detail.php?id=<?php echo $row['product_id']; ?>" class="product-card" data-name="<?php echo htmlspecialchars(strtolower($row['product_name'])); ?>" data-price="<?php echo $row['price']; ?>">
          <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>" />
          <div class="product-info">
            <div class="category-name"><?php echo htmlspecialchars($row['category_name']); ?></div>
            <h4><?php echo htmlspecialchars($row['product_name']); ?></h4>
            <div class="price">Rs. <?php echo number_format($row['price'], 2); ?></div>
          </div>
        </a>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No products found.</p>
    <?php endif; ?>
  </div>
</div>

<script>
  // Search filter
  const searchInput = document.getElementById('searchInput');
  const productGrid = document.getElementById('productGrid');
  const sortSelect = document.getElementById('sortSelect');

  searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase();
    filterAndSortProducts(query, sortSelect.value);
  });

  sortSelect.addEventListener('change', () => {
    const query = searchInput.value.toLowerCase();
    filterAndSortProducts(query, sortSelect.value);
  });

  function filterAndSortProducts(query, sortOrder) {
    let cards = Array.from(productGrid.children);

    // Filter
    cards.forEach(card => {
      const title = card.querySelector('h4').textContent.toLowerCase();
      const category = card.querySelector('.category-name').textContent.toLowerCase();
      const match = title.includes(query) || category.includes(query);
      card.style.display = match ? '' : 'none';
    });

    // Sort only visible cards
    cards = cards.filter(card => card.style.display !== 'none');

    cards.sort((a, b) => {
      if (sortOrder === 'name-asc') {
        return a.dataset.name.localeCompare(b.dataset.name);
      } else if (sortOrder === 'name-desc') {
        return b.dataset.name.localeCompare(a.dataset.name);
      } else if (sortOrder === 'price-asc') {
        return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
      } else if (sortOrder === 'price-desc') {
        return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
      }
      return 0;
    });

    // Append sorted cards back
    cards.forEach(card => productGrid.appendChild(card));
  }
</script>
</body>
</html>

