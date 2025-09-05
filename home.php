<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Eco Carry | The Carry That Cares</title>
  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }
    body {
      background-color: #f4f7f3;
      color: #333;
    }
    nav {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  background-color: #2d4b36;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 40px;
  z-index: 1000;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

    nav .logo {
      font-size: 1.8rem;
      font-weight: bold;
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
    }
    nav .buttons {
      display: flex;
      gap: 10px;
    }
    nav .buttons a {
      padding: 8px 14px;
      background-color: #66bb6a;
      border-radius: 6px;
      text-decoration: none;
      color: white;
      font-weight: bold;
    }
    /* Banner Slideshow */
    #banner {
      position: relative;
      height: 900px; 
      /* height: 100vh; */
      overflow: hidden;
    }
    .slide-img {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: contain; /* 👈 Ensures the full image fits without cropping */
  top: 0;
  left: 0;
  opacity: 0;
  transition: opacity 1s ease-in-out;
  z-index: 0;
  background-color: #ffffff; /* Optional: background behind image */
}


    .slide-img.active {
      opacity: 1;
      z-index: 1;
    }
    .banner-text {
      position: absolute;
      top: 20%;
      left: 10%;
      color: white;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
      z-index: 2;
      max-width: 600px;
    }
    .banner-text h1 {
      font-size: 3rem;
      margin-bottom: 10px;
    }
    .banner-text p {
      font-size: 1.2rem;
      margin-bottom: 20px;
    }
    .banner-text button {
      padding: 12px 24px;
      background-color: #66bb6a;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
    }
    .banner-text button a {
      color: white;
      text-decoration: none;
    }

    /* Slideshow Controls */
    .prev, .next {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background-color: rgba(0,0,0,0.5);
      color: white;
      padding: 12px;
      border-radius: 50%;
      cursor: pointer;
      user-select: none;
      font-size: 24px;
      z-index: 3;
      transition: background-color 0.3s ease;
    }
    .prev:hover, .next:hover {
      background-color: rgba(0,0,0,0.8);
    }
    .prev { left: 20px; }
    .next { right: 20px; }

    /* Dots */
    .dots {
      position: absolute;
      bottom: 15px;
      width: 100%;
      text-align: center;
      z-index: 3;
    }
    .dot {
      display: inline-block;
      width: 12px;
      height: 12px;
      margin: 0 6px;
      background-color: rgba(255,255,255,0.6);
      border-radius: 50%;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .dot.active {
      background-color: #66bb6a;
    }

    /* Search & Filter */
    .search-filter {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 20px;
    }
    .search-filter input, .search-filter select {
      padding: 10px;
      width: 250px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }
    /* Section Titles */
    .categories {
      text-align: center;
      margin: 30px 0 10px 0;
    }
    .categories h2 {
      font-size: 2rem;
      margin-bottom: 10px;
    }
    .categories span {
      margin: 0 10px;
      font-weight: bold;
      color: #2d4b36;
    }
    /* Products */
    #product1 {
      padding: 40px 20px;
      text-align: center;
    }
    #product1 .pro-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    .pro {
      background-color: #fff;
      border: 1px solid #ccc;
      width: 250px;
      padding: 16px;
      border-radius: 12px;
      transition: transform 0.3s ease;
    }
    .pro:hover {
      transform: translateY(-5px);
    }
    .pro img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
    }
    .description {
      margin-top: 10px;
    }
    .description h5 {
      font-size: 1.1rem;
      margin: 8px 0;
    }
    .description h4 {
      color: #2d4b36;
      font-weight: bold;
    }
    .btn.add-to-cart {
      padding: 8px 16px;
      background-color: #66bb6a;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
    }
    footer {
      text-align: center;
      background-color: #2d4b36;
      color: white;
      padding: 20px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav>
  <div class="logo">Eco Carry</div>
  <ul>
    <li><a href="#">Home</a></li>
    <li><a href="#product1">Shop</a></li>
    <li><a href="#">About</a></li>
  </ul>
  <div class="buttons">
  <a href="contact.php">Contact</a>
  <a href="login.php">Login</a>
</div>

                
 
</nav>

<!-- Banner with Slideshow -->
<section id="banner">
  <img src="images/Gingham Shopper Bag.jpeg" class="slide-img" alt="Eco Bag 1" />
<img src="images/canvas totebag.jpeg" class="slide-img" alt="Eco Bag 2" />
<img src="images/String Rucksack Backpack.jpeg" class="slide-img" alt="Eco Bag 3" />
<img src="images/Bohosling.jpeg" class="slide-img" alt="Eco Bag 4" />
<img src="images/Bohosling.jpeg" class="slide-img" alt="Eco Bag 5" />
<!-- <img src="images/Bohosling.jpeg" class="slide-img" alt="Eco Bag 4" /> -->
  <div class="banner-text">
    <h1>Join the Green Movement</h1>
    <p>Say goodbye to plastic. Carry in style & sustainability.</p>
    <button><a href="#product1">Shop Now</a></button>
  </div>

  <div class="prev" onclick="changeSlide(-1)">&#10094;</div>
  <div class="next" onclick="changeSlide(1)">&#10095;</div>

  <div class="dots">
    <span class="dot active" onclick="goToSlide(0)"></span>
    <span class="dot" onclick="goToSlide(1)"></span>
    <span class="dot" onclick="goToSlide(2)"></span>
  </div>
</section>

<!-- Search and Filter -->
<div class="search-filter">
  <input type="text" id="searchInput" placeholder="Search bags..." onkeyup="filterProducts()" />
  <select id="categoryFilter" onchange="filterProducts()">
    <option value="">All Categories</option>
    <option value="Graphic & Canvas">Graphic & Canvas Bag</option>
    <option value="Backpack">Backpack</option>
    <option value="Sling">Sling Bag</option>
    <option value="Pouches">Pouches</option>

  </select>
</div>

<!-- Section Titles -->
<div class="categories">
  <h2>Shop by Category</h2>
  <span>Graphic & Canvas Bag</span>
  <span>Backpack</span>
  <span>Sling Bag</span>
  <span>Pouches</span>
</div>

<!-- Product Section -->
<section id="product1">
  <div class="pro-container" id="productContainer">
    <div class="pro" data-category="Graphic & Canvas" data-name="Eco Graphic Bag">
      <img src="images/Earthgraphic.jpeg" alt="Graphic Bag" />
      <div class="description">
        <h5>Eco Graphic Bag</h5>
        <h4>Rs. 850</h4>
      </div>
      <button class="btn add-to-cart">Add to Cart</button>
    </div>

    <div class="pro" data-category="Backpack" data-name="Eco Backpack">
      <img src="images/handmade himalayan bagpack.jpeg" alt="Eco Backpack" />
      <div class="description">
        <h5>Eco Backpack</h5>
        <h4>Rs. 1250</h4>
      </div>
      <button class="btn add-to-cart">Add to Cart</button>
    </div>

    <div class="pro" data-category="Sling" data-name="Natural Sling Bag">
      <img src="images/jutecrossbody.jpeg" alt="Sling Bag" />
      <div class="description">
        <h5>Natural Sling Bag</h5>
        <h4>Rs. 720</h4>
      </div>
      <button class="btn add-to-cart">Add to Cart</button>
    </div>
    
    <div class="pro" data-category="Pouches" data-name="Pouches">
      <img src="images/Beige Makeup Bag.jpeg" alt="Pouches" />
      <div class="description">
        <h5>Pouches</h5>
        <h4>Rs. 400</h4>
      </div>
      <button class="btn add-to-cart">Add to Cart</button>
    </div>
    
  </div>
</section>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Eco Carry. The Carry That Cares.</p>
</footer>

<script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('.slide-img');
  const dots = document.querySelectorAll('.dot');
  let slideInterval;

  function showSlide(index) {
    if(index < 0) index = slides.length - 1;
    if(index >= slides.length) index = 0;
    currentSlide = index;

    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === index);
    });

    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === index);
    });
  }

  function changeSlide(n) {
    showSlide(currentSlide + n);
    resetInterval();
  }

  function goToSlide(n) {
    showSlide(n);
    resetInterval();
  }

  function resetInterval() {
    clearInterval(slideInterval);
    slideInterval = setInterval(() => {
      showSlide(currentSlide + 1);
    }, 4000);
  }

  // Initialize slideshow
  showSlide(currentSlide);
  slideInterval = setInterval(() => {
    showSlide(currentSlide + 1);
  }, 4000);

  // Filter products by search & category
  function filterProducts() {
    const input = document.getElementById("searchInput").value.toLowerCase();
    const category = document.getElementById("categoryFilter").value;
    const products = document.querySelectorAll("#productContainer .pro");

    products.forEach((product) => {
      const name = product.getAttribute("data-name").toLowerCase();
      const prodCat = product.getAttribute("data-category");
      const matchesSearch = name.includes(input);
      const matchesCategory = !category || prodCat === category;

      product.style.display = (matchesSearch && matchesCategory) ? "block" : "none";
    });
  }
</script>

</body>
</html>
