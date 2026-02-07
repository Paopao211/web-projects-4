<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Recipes | Sweet Cake</title>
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

    /* HEADER */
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

    /* HERO */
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

    /* RECIPES */
    .recipes {
        padding: 60px 40px;
        text-align: center;
        background: rgba(255,255,255,0.9);
        max-width: 1200px;
        margin: -60px auto 60px auto;
        border-radius: 15px;
    }

    .recipes h2 {
        font-size: 32px;
        margin-bottom: 30px;
        color: #ff6f91;
    }

    .recipe-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .recipe-card {
        width: 250px;
        background: #fff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-align: left;
    }

    .recipe-card img {
        width: 100%;
        border-radius: 10px;
        height: 160px;
        object-fit: cover;
    }

    .recipe-card h3 {
        margin: 12px 0 8px;
        color: #ff6f91;
    }

    .recipe-card ul {
        padding-left: 20px;
        margin-bottom: 10px;
    }

    .recipe-card li {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .recipe-card button {
        width: 100%;
        padding: 10px;
        border: none;
        background: #ff6f91;
        color: #fff;
        border-radius: 20px;
        cursor: pointer;
    }

    .recipe-card button:hover {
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
    <h1>🍰 Recipes Cake</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="recipes.php" class="active">Recipes</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <h2>Our Cake Recipes</h2>
  
</section>

<!-- RECIPES -->
<section class="recipes">
    <h2>8 Delicious Cake Recipes</h2>
    <div class="recipe-container">

        <div class="recipe-card">
            <img src="https://ichef.bbci.co.uk/food/ic/food_16x9_1600/recipes/easy_chocolate_cake_31070_16x9.jpg">
            <h3>Chocolate Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>1/2 cup cocoa powder</li>
                <li>2 eggs</li>
                <li>1 cup milk</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://thescranline.com/wp-content/uploads/2025/02/VANILLA-CAKE-25-S-01.jpg">
            <h3>Vanilla Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>2 eggs</li>
                <li>1 cup milk</li>
                <li>1 tsp vanilla</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://pastrybysaloni.com/wp-content/uploads/2025/05/eggless-strawberry-cake-recipe.jpg">
            <h3>Strawberry Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>Fresh strawberries</li>
                <li>2 eggs</li>
                <li>1 cup milk</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://www.foodandwine.com/thmb/aW2VhgYmhTt7W54PBw3UEVPbr5g=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/FW-HolidayDI_Site-LandingPageStoryCovers_RecipesForMashama-RedVelvetCakeWithCoconut-f25044b2466c4e35a5bed3d1be668dad.jpg">
            <h3>Red Velvet Cake</h3>
            <ul>
                <li>2 1/2 cups flour</li>
                <li>1 1/2 cups sugar</li>
                <li>2 eggs</li>
                <li>1 cup buttermilk</li>
                <li>2 tbsp cocoa powder</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://preppykitchen.com/wp-content/uploads/2022/06/Lemon-Cake-Recipe.jpg">
            <h3>Lemon Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>2 eggs</li>
                <li>1/2 cup lemon juice</li>
                <li>1 tsp lemon zest</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://www.thepancakeprincess.com/wp-content/uploads/2025/03/IMG_6046-500x375.jpg">
            <h3>Carrot Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>2 eggs</li>
                <li>1 1/2 cups grated carrot</li>
                <li>1 tsp cinnamon</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://images.immediate.co.uk/production/volatile/sites/30/2020/08/coffee-cake-4d37cac.jpg">
            <h3>Coffee Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>2 eggs</li>
                <li>1/2 cup brewed coffee</li>
                <li>1 tsp vanilla</li>
            </ul>
            <button>View Recipe</button>
        </div>

        <div class="recipe-card">
            <img src="https://pastrybysaloni.com/wp-content/uploads/2025/07/best-eggless-black-forest-cake-for-beginners.webp">
            <h3>Black Forest Cake</h3>
            <ul>
                <li>2 cups flour</li>
                <li>1 cup sugar</li>
                <li>2 eggs</li>
                <li>1 cup cherry syrup</li>
                <li>1/2 cup cocoa powder</li>
            </ul>
            <button>View Recipe</button>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <p> Sweet Cake Shop</p>
</footer>

</body>
</html>
