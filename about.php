<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About | Sweet Cake Shop</title>

    <style>
        /* RESET */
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

        /* HEADER / NAV BAR */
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
            transition: 0.3s;
        }

        nav a:hover {
            background: rgba(255,255,255,0.3);
            color: #ff6f91;
        }

        nav a.active {
            border-bottom: 2px solid #ff6f91;
        }

        /* HERO SECTION */
        .hero {
            background-image: url("https://images.unsplash.com/photo-1606755962773-46a1f2fcb7b6");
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

        /* About Section */
        .about {
            padding: 60px 40px;
            background: rgba(255,255,255,0.9);
            max-width: 1000px;
            margin: -60px auto 60px auto;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .about h3 {
            font-size: 28px;
            color: #ff6f91;
            margin-bottom: 20px;
            text-align: center;
        }

        .about p {
            font-size: 16px;
            line-height: 1.7;
            color: #333;
            text-align: justify;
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

    <!-- HEADER -->
    <header>
        <h1>🍰 About Cake</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="recipes.php">Recipes</a>
            <a href="about.php" class="active">About</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        
        <p>Learn more about Sweet Cake Shop 🍰</p>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about">
        <h3>Our Story</h3>
        <p>
            Sweet Cake Shop was founded with love for baking and a passion for creating delightful treats. 
            We believe every cake tells a story, and every bite brings happiness. Our cakes are freshly baked 
            daily using the finest ingredients to ensure that every occasion becomes extra special. 
            From classic chocolate to fruity delights, we make every cake with care and creativity.
        </p>
        <p>
            Our mission is to bring joy through delicious cakes and desserts, making every celebration memorable. 
            We aim to provide excellent service, exceptional quality, and unforgettable flavors for our customers.
        </p>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>Meicel Ann Villanueva Singca | Sweet Cake Shop</p>
    </footer>

</body>
</html>
