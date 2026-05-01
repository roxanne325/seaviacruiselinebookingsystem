<?php
session_start();
// Database Connection
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7-Night Bahamian Cruise | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-dark: rgba(9, 29, 54, 0.85);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --accent-gold: #c5a059;
            --action-cyan: #00a4bd; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f9; overflow-x: hidden; color: #333; }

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

        .itinerary-header { background: white; color: var(--navy); padding: 40px 10%; display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #eee; }
        .header-left h2 { font-size: 36px; font-weight: 400; color: #1e3a5a; margin-bottom: 15px; max-width: 700px; }
        .cruise-meta { display: flex; gap: 20px; font-size: 16px; color: #333; border-left: 2px solid #ddd; padding-left: 20px; }
        .header-right { text-align: right; }
        .price-usd { font-size: 32px; font-weight: 400; color: #333; }
        .price-php { font-size: 26px; color: #333; font-weight: 300; }
        .tax-disclaimer { font-size: 11px; color: #777; margin: 10px 0; }
        .view-staterooms-btn { background: var(--action-cyan); color: white; padding: 12px 40px; border-radius: 4px; text-decoration: none; display: inline-block; font-weight: 600; }

        .marvel-promo { text-align: center; padding: 60px 10%; background: #fff; border-top: 1px solid #eee; }
        .marvel-promo h3 { font-size: 28px; color: var(--navy); margin-bottom: 20px; }
        .marvel-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px; }
        .marvel-card img { width: 100%; border-radius: 4px; margin-bottom: 15px; }
        .marvel-card h4 { font-size: 18px; margin-bottom: 10px; color: var(--navy); }
        .marvel-card p { font-size: 14px; color: #666; line-height: 1.5; margin-bottom: 15px; }
        .marvel-card ul { list-style: none; text-align: left; padding-left: 10px; }
        .marvel-card li { font-size: 13px; color: #555; margin-bottom: 5px; position: relative; padding-left: 15px; }
        .marvel-card li::before { content: "✓"; position: absolute; left: 0; color: var(--action-cyan); font-weight: bold; }

        .itinerary-section { padding: 60px 10%; background: #f9f9f9; }
        .day-block { background: white; margin-bottom: 40px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .day-img-container { height: 400px; overflow: hidden; position: relative; }
        .day-img-container img { width: 100%; height: 100%; object-fit: cover; }
        .day-badge { position: absolute; top: 20px; left: 20px; background: white; padding: 10px 15px; border: 1px solid #ddd; text-align: center; }
        .day-badge span { display: block; font-size: 12px; text-transform: uppercase; }
        .day-badge strong { font-size: 24px; }
        
        .day-details { padding: 40px; display: grid; grid-template-columns: 1fr 1.5fr; gap: 40px; }
        .port-info h3 { font-size: 24px; color: var(--navy); margin-bottom: 5px; }
        .port-info .time { font-size: 14px; font-weight: 700; color: #555; margin-bottom: 20px; display: block; }
        .port-info p { font-size: 15px; line-height: 1.6; color: #666; }
        
        .things-to-do h4 { font-size: 16px; text-transform: uppercase; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .things-to-do ul { list-style: none; }
        .things-to-do li { font-size: 14px; margin-bottom: 10px; color: #444; padding-left: 20px; position: relative; }
        .things-to-do li::before { content: "•"; position: absolute; left: 0; color: var(--action-cyan); font-weight: bold; }

        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; }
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
                    <a href="plancruise.php" class="nav-link">Destinations</a>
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

<div class="itinerary-header">
    <div class="header-left">
        <h2>7-Night Bahamian Cruise from Galveston with Seavia Cruise Line PH at Sea</h2>
        <div class="cruise-meta">
            <div>June 12 - 19, 2026</div>
            <div style="margin-left: 20px;">Ship: Seavia Adventure</div>
        </div>
    </div>
    <div class="header-right">
        <div style="font-size: 14px; color: #666;">Starting from</div>
        <div class="price-usd">$599 <span style="font-size: 16px;">USD</span></div>
        <div class="price-php">₱35,866.02 <span style="font-size: 14px;">PHP</span></div>
        <p class="tax-disclaimer">Price including Taxes, Fees & Port Expenses.</p>
        <a href="viewstaterooms.php" class="view-staterooms-btn">View Staterooms</a>
    </div>
</div>

<section class="itinerary-section">
    <h2 style="margin-bottom: 40px; color: var(--navy);">Cruise Itinerary</h2>

    <?php
    $itinerary_query = mysqli_query($conn, "SELECT * FROM cruise_itinerary ORDER BY id ASC");
    if(mysqli_num_rows($itinerary_query) > 0):
        while($row = mysqli_fetch_assoc($itinerary_query)):
    ?>
    <div class="day-block">
        <div class="day-img-container">
            <?php 
                $img_src = !empty($row['image_path']) ? $row['image_path'] : 'sea_view.jpg';
            ?>
            <img src="<?php echo htmlspecialchars($img_src); ?>" alt="Destination">
            <div class="day-badge"><span>Day</span><strong><?php echo htmlspecialchars($row['day_number']); ?></strong></div>
        </div>
        <div class="day-details">
            <div class="port-info">
                <h3><?php echo htmlspecialchars($row['location']); ?></h3>
                <span class="time"><?php echo htmlspecialchars($row['time_info']); ?></span>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
            </div>
            <div class="things-to-do">
                <h4>🔭 Some Things to See & Do</h4>
                <ul>
                    <?php 
                    $activities = explode("\n", $row['activities']);
                    foreach($activities as $act) {
                        if(trim($act) != "") echo "<li>" . htmlspecialchars(trim($act)) . "</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
    <?php 
        endwhile; 
    else:
        echo "<p style='text-align:center;'>Itinerary details are currently being updated. Please check back later.</p>";
    endif;
    ?>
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