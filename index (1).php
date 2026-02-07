<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sweet Cake Shop</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-image: url("https://images.unsplash.com/photo-1499636136210-6f4ee915583e");
            background-size: cover;
            background-attachment: fixed;
        }

        /* Header */
        header {
            background-image: url("https://images.unsplash.com/photo-1519681393784-d120267933ba");
            background-size: cover;
            background-position: center;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            color: #fff;
            background: rgba(0,0,0,0.4);
            padding: 8px 15px;
            border-radius: 10px;
        }

        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            background: rgba(0,0,0,0.4);
            padding: 8px 12px;
            border-radius: 8px;
        }

        /* Hero */
        .hero {
            background-image: url("https://images.unsplash.com/photo-1542826438-bd32f43d626f");
            background-size: cover;
            background-position: center;
            text-align: center;
            padding: 130px 20px;
            color: #fff;
        }

        .hero h2,
        .hero p {
            background: rgba(0,0,0,0.5);
            display: inline-block;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .hero h2 {
            font-size: 40px;
        }

        .hero button {
            margin-top: 20px;
            padding: 12px 30px;
            border: none;
            background: #ff6f91;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            border-radius: 20px;
        }

        /* Cakes */
        .cakes {
            padding: 60px 40px;
            text-align: center;
            background-image: url("https://images.unsplash.com/photo-1603532648955-039310d9ed75");
            background-size: cover;
            background-position: center;
        }

        .cakes h2 {
            margin-bottom: 30px;
            background: rgba(255,255,255,0.9);
            display: inline-block;
            padding: 10px 20px;
            border-radius: 10px;
        }

        .cake-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .cake-card {
            width: 250px;
            background: rgba(255,255,255,0.95);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            padding: 15px;
        }

        .cake-card img {
            width: 100%;
            border-radius: 10px;
        }

        .cake-card h3 {
            margin: 10px 0;
        }

        .cake-card p {
            color: #ff6f91;
            font-weight: bold;
        }

        /* Footer */
        footer {
            background-image: url("https://images.unsplash.com/photo-1519681393784-d120267933ba");
            background-size: cover;
            text-align: center;
            padding: 20px;
            color: #fff;
        }

        footer p {
            background: rgba(0,0,0,0.5);
            display: inline-block;
            padding: 10px 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <header>
        <h1>🍰 Sweet Cake</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="recipes.php">Recipes</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h2>Delicious Cakes for Every Occasion</h2><br>
        <p>Freshly baked with love ❤️</p><br>
        <button>Order Now</button>
    </section>

    <!-- Cake Section -->
    <section class="cakes">
        <h2>Our Best Cakes</h2>

        <div class="cake-container">
            <div class="cake-card">
                <img src="https://ichef.bbci.co.uk/food/ic/food_16x9_1600/recipes/easy_chocolate_cake_31070_16x9.jpg">
                <h3>Chocolate Cake</h3>
                <p>₱450</p>
            </div>

            <div class="cake-card">
                <img src="https://www.simplyrecipes.com/thmb/_HjgacnVkPBw0Milr3aReqnfb54=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/Simply-Recipes-Strawberry-Cake-LEAD-9-02d65bfdfd564146804192f8f6ceebb8.jpg">
                <h3>Strawberry Cake</h3>
                <p>₱500</p>
            </div>

            <div class="cake-card">
                <img src="https://cdn.jwplayer.com/v2/media/rMnm5tuT/poster.jpg?width=1280">
                <h3>Vanilla Cake</h3>
                <p>₱400</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>Meicel Ann    Sweet Cake Shop</p>
    </footer>

</body>
</html>
