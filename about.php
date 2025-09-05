<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Eco-Friendly Bags</title>
    <!-- <link rel="stylesheet" href="styles.css"> -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f0fdf4;
            color: #2f4f2f;
        }

        header {
            background-color: rgba(76, 175, 80, 0.95);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        nav ul {
            list-style-type: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav ul li {
            display: inline;
        }
        
        
        .signIn {
    font-family: 'Poppins', sans-serif;
    font-size: 20px; /*matches nav links */
    background-color: white;
    margin-top: -5px;
    color: #4caf50;
    border: 2px solid #4caf50;
    border-radius: 8px;
    padding: 8px 16px;
    margin-left: 15px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s ease, color 0.3s ease;
}

.signIn:hover {
    background-color: #4caf50;
    color: white;
}



        nav ul li a, .signIn {
            color: white;
            background: none;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 15px;
            transition: background 0.3s, color 0.3s;
            border-radius: 5px;
        }

        nav ul li a:hover, .signIn:hover {
            background: white;
            color: #4caf50;
        }

        .about-section {
            padding: 60px 20px;
            background-color: #ffffff;
            margin: 40px auto;
            max-width: 1000px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .about-section h1 {
            text-align: center;
            color: #4caf50;
            font-size: 42px;
            margin-bottom: 20px;
        }

        .about-content {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: center;
            justify-content: center;
        }

        .about-text {
            flex: 1 1 400px;
            font-size: 18px;
            line-height: 1.8;
        }

        .about-image {
            flex: 1 1 100px;
        }

        .about-image img {
            width: 80%;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .mission-highlight {
            text-align: center;
            margin-top: 50px;
            background: #e8f5e9;
            padding: 30px;
            border-radius: 15px;
        }

        .mission-highlight h2 {
            color: #388e3c;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .mission-highlight p {
            font-size: 18px;
        }

        .reviews-section {
            background: #ffffff;
            margin: 40px auto;
            max-width: 1000px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px 20px;
        }

        .reviews-section h2 {
            text-align: center;
            color: #4caf50;
            font-size: 32px;
            margin-bottom: 30px;
        }

        .review {
            background: #f1f8f4;
            padding: 20px;
            border-left: 5px solid #4caf50;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .review p {
            margin: 0;
            font-size: 16px;
        }

        .review .name {
            font-weight: bold;
            color: #2e7d32;
            margin-top: 10px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background-color: rgba(76, 175, 80, 0.95);
            color: white;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .about-content {
                flex-direction: column;
            }

            .about-section h1, .reviews-section h2 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

<header>
    Eco-Friendly Bags
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="#bestsellers">Bestsellers</a></li>
            <li><a href="#offers">Offers</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#wishlist">Wishlist</a></li>
            <li><button class="signIn" onclick="location.href='login.php';">Login</button></li>
        </ul>
    </nav>
</header>

<section class="about-section">
    <h1>Our Story</h1>
    <div class="about-content">
        <div class="about-text">
            <p><strong>Eco-Friendly Bags</strong> began with one goal — to combine fashion with purpose. We craft beautiful bags from recycled and natural materials that are stylish, strong, and sustainable.</p>
            <p>Our designs are ethically made, supporting local communities and encouraging eco-conscious living. Whether it's a tote or a travel bag, each piece tells a story of impact and intention.</p>
        </div>
        <div class="about-image">
            <img src="aboutus.png" alt="Eco-friendly bags display">
        </div>
    </div>

    <div class="mission-highlight">
        <h2>🌱 Our Mission</h2>
        <p>We’re committed to reducing waste, supporting artisans, and inspiring mindful choices—one eco bag at a time.</p>
    </div>
</section>

<section class="reviews-section">
    <h2>Customer Reviews</h2>

    <div class="review">
        <p>"Absolutely love the jute crossbody! Stylish and guilt-free shopping 💚"</p>
        <div class="name">– Anjali M.</div>
    </div>

    <div class="review">
        <p>"I take my Himalayan bagpack everywhere — strong, roomy, and totally unique!"</p>
        <div class="name">– Ravi T.</div>
    </div>

    <div class="review">
        <p>"It's hard to find quality and sustainability together. You nailed it!"</p>
        <div class="name">– Sushma K.</div>
    </div>

</section>

<footer class="footer">
    &copy; 2025 Eco-Friendly Bags. All rights reserved.
</footer>

</body>
</html>
