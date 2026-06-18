<?php
require_once 'includes/db.php';

// Fetch donations that are available
$sql = "SELECT * FROM donations WHERE status = 'Available' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Food | ShareBite</title>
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
                <li><a href="available_food.php" class="active">Available Food</a></li>
                <li><a href="donate.php" class="btn btn-primary">Donate Now</a></li>
            </ul>
        </nav>
    </header>

    <section class="section">
        <h2 class="section-title">Available Food Donations</h2>
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; text-align: center; margin-bottom: 2rem;">
                <i class="fa-solid fa-circle-check"></i> Thank you! Your donation has been successfully listed.
            </div>
        <?php endif; ?>

        <div class="table-container">
            <?php if ($result && $result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Donor</th>
                            <th>Food Details</th>
                            <th>Quantity</th>
                            <th>Pickup Address</th>
                            <th>Contact</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($row['donor_name']); ?></strong><br><small style="color: #888;"><?php echo date('M d, Y h:i A', strtotime($row['created_at'])); ?></small></td>
                                <td><?php echo htmlspecialchars($row['food_details']); ?></td>
                                <td><span style="background: #e0f2f1; padding: 0.2rem 0.5rem; border-radius: 5px; font-weight: 600; color: #00695c;"><?php echo htmlspecialchars($row['quantity']); ?></span></td>
                                <td><i class="fa-solid fa-location-dot" style="color:var(--accent);"></i> <?php echo htmlspecialchars($row['pickup_address']); ?></td>
                                <td><i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($row['contact_number']); ?></td>
                                <td><span class="status-badge status-available"><?php echo htmlspecialchars($row['status']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem;">
                    <i class="fa-solid fa-basket-shopping" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <h3 style="color: #666;">No food donations available right now.</h3>
                    <p>Check back later or be the first to <a href="donate.php" style="color: var(--primary); font-weight: 600;">donate</a>!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 ShareBite - Food Waste Management Project. All rights reserved.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
