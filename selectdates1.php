<?php
session_start();
// Database connection
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Dynamically change the title or data based on the URL
$destination = isset($_GET['destination']) ? mysqli_real_escape_string($conn, $_GET['destination']) : "The Bahamas";

// NEW: Ship Filter Logic
$ship_filter = isset($_GET['ship']) ? mysqli_real_escape_string($conn, $_GET['ship']) : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Dates | Seavia Cruise Line</title>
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

        /* --- DATE SELECTION LAYOUT --- */
        .page-header { background: #f8f9fa; padding: 40px 10%; border-bottom: 1px solid #ddd; }
        .page-header h2 { color: var(--navy); text-transform: uppercase; letter-spacing: 1px; }

        /* --- NEW: SHIP FILTER BAR STYLING --- */
        .ship-filter-bar { background: #fff; padding: 15px 10%; border-bottom: 1px solid #eee; display: flex; gap: 15px; align-items: center; }
        .filter-label { font-weight: 700; font-size: 14px; color: var(--navy); }
        .filter-link { text-decoration: none; padding: 8px 20px; border-radius: 20px; border: 1px solid #ddd; color: #666; font-size: 13px; font-weight: 600; transition: 0.3s; }
        .filter-link:hover { border-color: var(--light-blue); color: var(--light-blue); }
        .filter-link.active { background: var(--light-blue); color: white; border-color: var(--light-blue); }

        .selection-container { padding: 60px 10%; min-height: 600px; }
        .date-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; }
        
        .date-card { background: white; border: 1px solid #eee; padding: 25px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; }
        .date-card:hover { border-color: var(--light-blue); transform: translateY(-3px); }
        
        .date-info h4 { color: var(--navy); font-size: 18px; margin-bottom: 5px; }
        .date-info p { color: #666; font-size: 14px; }
        
        .price-info { text-align: right; }
        .price-info .amount { display: block; font-size: 22px; font-weight: 800; color: var(--navy); }
        .price-info .sub { font-size: 12px; color: #999; text-transform: uppercase; }

        .select-btn { margin-top: 10px; background: var(--btn-blue); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 12px; font-weight: 700; text-transform: uppercase; display: inline-block; transition: 0.3s; }
        .select-btn:hover { background: var(--navy); }

        /* --- FOOTER --- */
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

<div class="page-header">
    <h2>Available Sailing Dates: <?php echo htmlspecialchars($destination); ?></h2>
    <p>All cruises depart from Miami, FL.</p>
</div>

<div class="ship-filter-bar">
    <span class="filter-label">Filter by Ship:</span>
    <a href="selectdates1.php?destination=<?php echo urlencode($destination); ?>" class="filter-link <?php echo $ship_filter == '' ? 'active' : ''; ?>">All Ships</a>
    <a href="selectdates1.php?destination=<?php echo urlencode($destination); ?>&ship=Seavia Adventure" class="filter-link <?php echo $ship_filter == 'Seavia Adventure' ? 'active' : ''; ?>">Seavia Adventure</a>
    <a href="selectdates1.php?destination=<?php echo urlencode($destination); ?>&ship=Seavia Destiny" class="filter-link <?php echo $ship_filter == 'Seavia Destiny' ? 'active' : ''; ?>">Seavia Destiny</a>
</div>

<section class="selection-container">
    <h3>Choose your departure date:</h3>
    
    <div class="date-grid">
        <?php
        // Build query based on selection
        $sql = "SELECT * FROM cruise_schedules WHERE destination = '$destination'";
        
        // Add ship filtering to the query if a ship is picked
        if ($ship_filter != "") {
            $sql .= " AND ship_name = '$ship_filter'";
        }
        
        $sql .= " ORDER BY departure_date ASC";
        $dates_result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($dates_result) > 0) {
            while($row = mysqli_fetch_assoc($dates_result)) {
                ?>
                <div class="date-card">
                    <div class="date-info">
                        <h4><?php echo date('F d, Y', strtotime($row['departure_date'])); ?></h4>
                        <p><?php echo $row['nights']; ?> Nights • <?php echo $row['ship_name']; ?></p>
                        <a href="junedates.php?id=<?php echo $row['id']; ?>" class="select-btn">Select Date</a>
                    </div>
                    <div class="price-info">
                        <span class="sub">From</span>
                        <span class="amount">$<?php echo number_format($row['price'], 0); ?></span>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No sailing dates available for the selected ship at this destination.</p>";
        }
        ?>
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