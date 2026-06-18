<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Food | ShareBite</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header>
        <nav>
            <a href="index.php" class="logo">
                <i class="fa-solid fa-leaf"></i> ShareBite
            </a>
            <ul class="nav-links">
                <li><button id="themeSwitch" class="theme-switch" aria-label="Toggle Theme"><i class="fa-solid fa-moon"></i></button></li>
                <li><a href="index.php">Home</a></li>
                <li><a href="available_food.php">Available Food</a></li>
                <li><a href="donate.php" class="btn btn-primary active">Donate Now</a></li>
            </ul>
        </nav>
    </header>

    <section class="section">
        <h2 class="section-title">Donate Surplus Food</h2>
        
        <div class="form-container">
            <p style="text-align: center; margin-bottom: 2rem;">Please fill out the form below to list your available surplus food.</p>
            
            <form action="process_donation.php" method="POST" id="donateForm">
                <div class="form-group">
                    <label for="donor_name">Your Name / Organization <span style="color:red;">*</span></label>
                    <input type="text" id="donor_name" name="donor_name" class="form-control" placeholder="e.g., John Doe / ABC Bakery" required>
                </div>

                <div class="form-group">
                    <label for="food_details">Food Details <span style="color:red;">*</span></label>
                    <textarea id="food_details" name="food_details" class="form-control" placeholder="Describe the food (e.g., 20 loaves of fresh bread, 5kg mixed vegetables)..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity <span style="color:red;">*</span></label>
                    <input type="text" id="quantity" name="quantity" class="form-control" placeholder="e.g., 20 servings, 5 kg" required>
                </div>

                <div class="form-group">
                    <label for="pickup_address">Pickup Address <span style="color:red;">*</span></label>
                    <textarea id="pickup_address" name="pickup_address" class="form-control" placeholder="Enter the full address for pickup..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="contact_number">Contact Number <span style="color:red;">*</span></label>
                    <input type="tel" id="contact_number" name="contact_number" class="form-control" placeholder="e.g., +1 234 567 8900" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;"><i class="fa-solid fa-paper-plane"></i> Submit Donation</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 ShareBite - Food Waste Management Project. All rights reserved.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
