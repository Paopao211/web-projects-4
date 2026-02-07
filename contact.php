<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact | Sweet Cake Shop</title>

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

        /* CONTACT FORM */
        .contact-section {
            max-width: 500px;
            background: rgba(255,255,255,0.95);
            margin: -60px auto 60px auto;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .contact-section h3 {
            text-align: center;
            color: #ff6f91;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .contact-section label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .contact-section input,
        .contact-section textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .contact-section textarea {
            resize: vertical;
            min-height: 100px;
        }

        .contact-section button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #ff6f91;
            color: #fff;
            font-size: 16px;
            border-radius: 20px;
            cursor: pointer;
        }

        .contact-section button:hover {
            background: #ff4d75;
        }

        /* FOOTER */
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
        <h1>🍰 Contact</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="recipes.php">Recipes</a>
            <a href="about.php">About</a>
            <a href="contact.php" class="active">Contact</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <h2>Contact Us</h2>
         
    </section>

    <!-- CONTACT FORM -->
    <section class="contact-section">
        <h3>Send Us a Message</h3>
        <form onsubmit="alert('Thank you! Your message has been sent.'); return false;">
            <label for="name">Name</label>
            <input type="text" id="name" placeholder="Your name" required>

            <label for="email">Email</label>
            <input type="email" id="email" placeholder="Your email" required>

            <label for="message">Message</label>
            <textarea id="message" placeholder="Type your message here..." required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>Meicel Ann Villanueva Singca Sweet Cake Shop</p>
    </footer>

</body>
</html>
