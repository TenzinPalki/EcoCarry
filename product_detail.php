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

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$product_id) {
  header("Location: category.php");
  exit();
}

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$product) {
  echo "Product not found.";
  exit();
}

// Hardcoded descriptions keyed by product_id
$hardcoded_descriptions = [
  1 => '<ul class="desc-list">
          <li>Durable canvas fabric ideal for everyday use.</li>
          <li>Spacious interior with sturdy handles for comfort.</li>
          <li>Eco-friendly and washable for long-term use.</li>
          <li>Classic tote design perfect for shopping or work.</li>
        </ul>',
  2 => '<ul class="desc-list">
          <li>Unique Earth graphic print inspired by nature.</li>
          <li>Made with sustainable materials and eco-friendly inks.</li>
          <li>Lightweight yet strong enough for daily essentials.</li>
          <li>Features reinforced stitching for added durability.</li>
        </ul>',
  3 => '<ul class="desc-list">
          <li>Handmade by skilled artisans from the Himalayan region.</li>
          <li>Robust construction with natural fibers for longevity.</li>
          <li>Comfortable padded straps for all-day wear.</li>
          <li>Perfect for travel, hiking, and daily adventures.</li>
        </ul>',
  4 => '<ul class="desc-list">
          <li>Boho-inspired design with vibrant patterns and colors.</li>
          <li>Lightweight sling style for easy carrying.</li>
          <li>Multiple compartments to organize your essentials.</li>
          <li>Made with soft, breathable fabric for comfort.</li>
        </ul>',
  5 => '<ul class="desc-list">
          <li>Stylish crossbody bag crafted from natural jute fiber.</li>
          <li>Compact yet spacious with adjustable strap.</li>
          <li>Perfect for casual outings and eco-conscious fashion.</li>
          <li>Durable and biodegradable material for sustainability.</li>
        </ul>',
  6 => '<ul class="desc-list">
          <li>Elegant beige makeup bag with multiple pockets.</li>
          <li>Water-resistant lining to protect your cosmetics.</li>
          <li>Compact size fits easily in handbags or luggage.</li>
          <li>Durable zipper closure for secure storage.</li>
        </ul>',
  7 => '<ul class="desc-list">
          <li>Classic gingham print shopper bag with timeless style.</li>
          <li>Lightweight and foldable for convenient storage.</li>
          <li>Strong handles for comfortable carrying.</li>
          <li>Made from sustainable, eco-friendly materials.</li>
        </ul>',
];

$description_html = $hardcoded_descriptions[$product['product_id']] ?? nl2br(htmlspecialchars($product['description']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo htmlspecialchars($product['product_name']); ?> | Eco Carry</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
  body {
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    background: #f4f7f3;
    color: #2d4b36;
  }
  nav {
    background-color: #2d4b36;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
    color: white;
    position: sticky;
    top: 0;
    z-index: 1000;
  }
  .nav-left .logo {
    font-weight: 700;
    font-size: 1.6rem;
    text-decoration: none;
    color: white;
  }
  .nav-right {
    display: flex;
    align-items: center;
    gap: 25px;
  }
  .nav-right a, .wishlist-btn {
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
  }
  .cart-icon {
    position: relative;
    font-size: 1.5rem;
    color: white;
    cursor: pointer;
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
  .container {
    display: flex;
    gap: 40px;
    padding: 40px;
  }
  .product-image img {
    max-width: 400px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .product-details {
    max-width: 500px;
  }
  .price {
    font-size: 1.5rem;
    color: #1b5e20;
    font-weight: bold;
  }
  .shipping {
    color: #777;
    margin: 10px 0 20px 0;
  }
  .quantity {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0;
  }
  .quantity button {
    padding: 5px 12px;
    font-size: 18px;
    border-radius: 6px;
    border: none;
    background-color: #2d4b36;
    color: white;
    cursor: pointer;
  }
  .quantity input {
    width: 40px;
    text-align: center;
    font-size: 16px;
  }
  .btn {
    background: #2e7d32;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    margin-right: 20px;
  }
  .wishlist-btn {
    border: 2px solid #2e7d32;
    padding: 10px;
    border-radius: 50%;
    background: none;
    cursor: pointer;
    color: #2e7d32;
    font-size: 1.2rem;
  }
  .wishlist-btn.active {
    color: #e91e63;
  }
  .description-box {
    margin-top: 30px;
    background: #f0f5f1;
    padding: 15px;
    border-radius: 10px;
    color: #38502c;
    font-size: 1rem;
    line-height: 1.6;
  }
  .desc-list {
    list-style-type: disc;
    padding-left: 22px;
    margin-top: 10px;
    margin-bottom: 0;
  }
  .desc-list li {
    margin-bottom: 8px;
  }
</style>
</head>
<body>

<nav>
  <div class="nav-left">
    <a href="category.php" class="logo">Eco Carry</a>
  </div>
  <div class="nav-right">
    <a href="category.php" class="nav-link">Home</a>
    <a href="cart.php" class="cart-icon" aria-label="Cart">
      <i class="fas fa-shopping-cart"></i>
      <span><?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?></span>
    </a>
  </div>
</nav>

<div class="container">
  <div class="product-image">
    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
  </div>
  <div class="product-details">
    <h2><?php echo htmlspecialchars($product['product_name']); ?></h2>
    <div class="price">Rs. <?php echo number_format($product['price'], 2); ?></div>
    <div class="shipping">Shipping charges will be attached.</div>

    <form method="post" action="add_to_cart.php">
      <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
      <div class="quantity">
        <label for="qty">Qty:</label>
        <button type="button" onclick="updateQty(-1)">-</button>
        <input type="text" id="qty" name="quantity" value="1" readonly>
        <button type="button" onclick="updateQty(1)">+</button>
      </div>
      <button type="submit" class="btn">Add to Cart</button>
     
      </button>
    </form>

    <div class="description-box" aria-label="Product description">
      <h4>Description:</h4>
      <?php echo $description_html; ?>
    </div>
  </div>
</div>

<script>
  function updateQty(delta) {
    const qty = document.getElementById("qty");
    let val = parseInt(qty.value);
    if (val + delta >= 1) qty.value = val + delta;
  }

  function toggleWishlist(btn) {
    btn.classList.toggle("active");
  }
</script>

</body>
</html>






