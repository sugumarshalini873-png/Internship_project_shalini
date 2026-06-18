<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareBite | Food Waste Management</title>
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Header -->
    <header>
        <nav>
            <a href="index.php" class="logo">
                <i class="fa-solid fa-leaf"></i> ShareBite
            </a>
            <ul class="nav-links">
                <li><button id="themeSwitch" class="theme-switch" aria-label="Toggle Theme"><i class="fa-solid fa-moon"></i></button></li>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="available_food.php">Available Food</a></li>
                <li><a href="donate.php" class="btn btn-primary">Donate Now</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Share the Food,<br>Stop the Waste.</h1>
            <p>Every day, tons of good food go to waste while millions go hungry. Join our mission to bridge the gap between surplus food and those who need it most.</p>
            <a href="donate.php" class="btn btn-accent"><i class="fa-solid fa-hand-holding-heart"></i> Donate Surplus Food</a>
            <a href="available_food.php" class="btn btn-primary" style="margin-left: 10px;"><i class="fa-solid fa-magnifying-glass"></i> Find Food</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <h2 class="section-title">How It Works</h2>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fa-solid fa-box-open feature-icon"></i>
                <h3>1. Have Surplus Food?</h3>
                <p>If you're a restaurant, bakery, or individual with extra fresh food, don't throw it away. Package it nicely.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-pen-to-square feature-icon"></i>
                <h3>2. List It on ShareBite</h3>
                <p>Fill out a simple form with the food details, quantity, and your location. It takes less than a minute.</p>
            </div>
            <div class="feature-card">
                <i class="fa-solid fa-truck-fast feature-icon"></i>
                <h3>3. We Connect You</h3>
                <p>NGOs, volunteers, and individuals in need can see your listing and contact you for immediate pickup.</p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section" style="background: var(--card-bg); text-align: center; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 5rem;">
        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem; color: var(--primary-dark);">Make a Difference Today</h2>
        <p style="font-size: 1.1rem; max-width: 600px; margin: 0 auto 2rem;">A small action from you can mean a warm meal for someone else. Start sharing your surplus food today and be a hero in your community.</p>
        <a href="donate.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">Get Started <i class="fa-solid fa-arrow-right"></i></a>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 ShareBite - Food Waste Management Project. All rights reserved.</p>
        <div style="margin-top: 1rem; font-size: 1.5rem;">
            <a href="#" style="color: white; margin: 0 10px;"><i class="fa-brands fa-facebook"></i></a>
            <a href="#" style="color: white; margin: 0 10px;"><i class="fa-brands fa-twitter"></i></a>
            <a href="#" style="color: white; margin: 0 10px;"><i class="fa-brands fa-instagram"></i></a>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
</body>
</html>
