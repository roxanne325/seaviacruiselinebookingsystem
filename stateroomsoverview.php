<?php
session_start();
// Database Connection
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch all staterooms from the database
$query = "SELECT * FROM staterooms ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staterooms Overview | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-dark: rgba(9, 29, 54, 0.85);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f9; overflow-x: hidden; color: #333; }

        /* --- NAVIGATION --- */
        header { position: sticky; top: 0; z-index: 1000; background-color: var(--navy); box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .main-nav { padding: 0 40px; display: flex; justify-content: space-between; align-items: center; height: 80px; }
        .logo-container { flex: 1; display: flex; justify-content: flex-start; }
        .logo-section { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--white); }
        .logo-section img { width: 55px; height: auto; }
        .logo-text { display: flex; flex-direction: column; line-height: 1; }
        .logo-text h1 { font-size: 18px; letter-spacing: 1px; font-weight: 900; margin: 0; color: var(--white); }
        .logo-text span { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; font-weight: 600; color: var(--white); opacity: 0.9; }

        .nav-menu-container { flex: 2; display: flex; justify-content: center; height: 100%; }
        .nav-menu { display: flex; list-style: none; height: 100%; align-items: center; gap: 5px; }
        .nav-item { position: relative; height: 100%; display: flex; align-items: center; }
        .nav-link { padding: 0 12px; color: var(--white); text-decoration: none; font-weight: 600; font-size: 12px; height: 100%; display: flex; align-items: center; transition: 0.2s; text-transform: uppercase; white-space: nowrap; }
        .nav-item:hover .nav-link { background: rgba(255, 255, 255, 0.1); border-bottom: 3px solid var(--white); }

        .auth-container { flex: 1; display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
        .auth-btn { background-color: var(--btn-blue); color: var(--white) !important; padding: 8px 18px !important; border-radius: 20px; font-size: 11px !important; font-weight: 700 !important; text-decoration: none; text-transform: uppercase; transition: 0.3s; }
        .auth-btn:hover { background-color: #1a4685; }
        .cart-link { color: var(--white); text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; display: flex; align-items: center; gap: 5px; }

        .dropdown-content { position: absolute; top: 80px; left: 50%; transform: translateX(-50%) translateY(10px); background-color: var(--dropdown-bg); min-width: 240px; box-shadow: 0 15px 30px rgba(0,0,0,0.2); border-radius: 0 0 8px 8px; padding: 20px; opacity: 0; visibility: hidden; transition: all 0.3s ease; display: flex; flex-direction: column; gap: 8px; }
        .nav-item:hover .dropdown-content { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .dropdown-group h4 { font-size: 11px; text-transform: uppercase; color: #777; margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 4px; }
        .dropdown-content a { color: var(--navy); text-decoration: none; font-size: 13px; padding: 6px 0; display: block; transition: 0.2s; }
        .dropdown-content a:hover { color: var(--light-blue); padding-left: 8px; background: #f8f9fa; }

        /* --- STATEROOM SPECIFIC CONTENT --- */
        .stateroom-hero { 
            height: 50vh; 
            background: linear-gradient(rgba(9, 29, 54, 0.7), rgba(9, 29, 54, 0.7)), url('stateroom_hero.jpg') center/cover; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            color: white; 
            text-align: center;
        }
        .stateroom-hero h1 { font-size: 48px; text-transform: uppercase; letter-spacing: 3px; }

        .intro-section { padding: 60px 15%; text-align: center; background: #fff; }
        .intro-section p { font-size: 18px; line-height: 1.8; color: #555; }

        /* DYNAMIC GRID STYLING */
        .stateroom-grid { padding: 40px 10%; display: grid; grid-template-columns: 1fr; gap: 50px; }
        .category-card { 
            display: flex; 
            background: white; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        }
        .category-img { flex: 1; min-height: 350px; background-size: cover; background-position: center; }
        .category-info { flex: 1.2; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        .category-info h2 { color: var(--navy); font-size: 28px; margin-bottom: 15px; text-transform: uppercase; }
        .category-info p { margin-bottom: 20px; line-height: 1.6; color: #666; }
        .specs { display: flex; gap: 20px; margin-bottom: 25px; font-size: 14px; font-weight: bold; color: var(--light-blue); }
        .btn-details { 
            align-self: flex-start; 
            padding: 12px 30px; 
            background: var(--navy); 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: 600; 
            transition: 0.3s;
        }
        .btn-details:hover { background: var(--light-blue); }

        .features-section { background: #eef2f5; padding: 80px 10%; text-align: center; }
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px; }
        
        .feature-item { 
            background: white;
            padding: 0; 
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .feature-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .feature-text { padding: 20px; }
        .feature-item h4 { color: var(--navy); margin-bottom: 10px; text-transform: uppercase; }
        
        @media (max-width: 900px) {
            .category-card { flex-direction: column; }
            .features-grid { grid-template-columns: 1fr; }
        }

        /* --- FOOTER --- */
        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; margin-top: 50px; }
        .footer-links { margin-bottom: 25px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; transition: 0.3s; }
        .footer-links a:hover { opacity: 1; color: var(--light-blue); }
        footer p { font-size: 11px; opacity: 0.5; margin-top: 20px; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo-container">
            <a href="index.php" class="logo-section">
                <img src="logo.png" alt="Seavia Logo">
                <div class="logo-text"><h1>SEAVIA</h1><span>Cruise Line PH</span></div>
            </a>
        </div>

        <div class="nav-menu-container">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="whyseavia.php" class="nav-link">Cruise with Seavia</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Explore Seavia</h4>
                            <a href="whyseavia.php">Why Cruise with Seavia</a>
                            <a href="whatincluded.php">What's Included</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="ships.php" class="nav-link">Our Ships</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Explore Our Ships</h4>
                            <a href="ships.php">Ships Overview</a>
                            <a href="seavia_adventure.php">Seavia Adventure</a>
                            <a href="seavia_destiny.php">Seavia Destiny</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">Destinations</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Places to Explore</h4>
                            <a href="bahamascruise.php">The Bahamas</a>
                            <a href="#">Caribbean</a>
                            <a href="#">Europe</a>
                            <a href="#">Alaska</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a href="plancruise.php" class="nav-link">Plan a Cruise</a></li>
                <li class="nav-item"><a href="alreadybooked.php" class="nav-link">My Bookings</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Help</a></li>
            </ul>
        </div>

        <div class="auth-container">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="userdashboard.php" class="auth-btn">Account</a>
                <a href="logout.php" class="auth-btn" style="background: transparent; border: 1px solid var(--white);">Logout</a>
            <?php else: ?>
                <a href="login.php" class="auth-btn">Sign In</a>
                <a href="register.php" class="auth-btn">Register</a>
            <?php endif; ?>
            <a href="cart.php" class="cart-link">🛒 Cart</a>
        </div>
    </nav>
</header>

<section class="stateroom-hero">
    <h1>Your Home at Sea</h1>
</section>

<section class="intro-section">
    <p>Experience the Seavia difference with roomy accommodations that blend modern comforts with refined luxury. 
    Designed with families in mind, our staterooms feature ample storage, flexible sleeping arrangements, 
    and the signature split-bathroom design in most categories.</p>
</section>

<div class="stateroom-grid">
    <?php 
    if (mysqli_num_rows($result) > 0) {
        // Loop through each room in the database
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="category-card">
                <div class="category-img" style="background-image: url('uploads/<?php echo $row['image']; ?>');"></div>
                
                <div class="category-info">
                    <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="specs">
                        <span>Sleeps <?php echo htmlspecialchars($row['sleeps']); ?></span>
                        <span><?php echo htmlspecialchars($row['size']); ?> sq. ft.</span>
                        <span style="color: #d9534f;">₱<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    <a href="stateroom_details.php?id=<?php echo $row['id']; ?>" class="btn-details">
                        VIEW <?php echo strtoupper(htmlspecialchars($row['name'])); ?>
                    </a>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p style='text-align:center; padding: 20px;'>No staterooms available at this time.</p>";
    }
    ?>
</div>

<section class="features-section">
    <h3>Magical Conveniences</h3>
    <div class="features-grid">
        <div class="feature-item">
            <img src="room-service.jpg" alt="Room Service" class="feature-img">
            <div class="feature-text">
                <h4>24-Hour Room Service</h4>
                <p>Complimentary in-room dining for breakfast, lunch, or a late-night snack.</p>
            </div>
        </div>
        <div class="feature-item">
            <img src="bathrooms.jpg" alt="Split Bathrooms" class="feature-img">
            <div class="feature-text">
                <h4>Split Bathrooms</h4>
                <p>Most rooms feature a bathroom with a tub/shower and another with a toilet/sink for easier sharing.</p>
            </div>
        </div>
        <div class="feature-item">
            <img src="host.jpg" alt="Stateroom Host" class="feature-img">
            <div class="feature-text">
                <h4>Stateroom Host</h4>
                <p>A dedicated host to handle your requests and provide nightly turn-down service.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="plancruise.php">Destinations</a>
        <a href="contact.php">Contact</a>
    </div>
    <p>© 2026 Seavia Cruise Line PH. All rights reserved.</p>
</footer>

</body>
</html>