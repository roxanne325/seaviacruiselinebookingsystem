<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Ships | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f9; overflow-x: hidden; color: #333; }

        /* --- NAVIGATION (CONSISTENT) --- */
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

        /* --- CONTENT --- */
        .ships-hero { height: 45vh; background: linear-gradient(rgba(9, 29, 54, 0.75), rgba(9, 29, 54, 0.75)), url('ships_banner.jpg'); background-size: cover; background-position: center; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; }
        .ships-hero h2 { font-size: 48px; font-weight: 900; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 2px; }
        .ships-hero p { font-size: 18px; opacity: 0.9; max-width: 600px; }

        .section-container { padding: 80px 10%; text-align: center; }
        .promo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px; margin-top: 50px; }
        .promo-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: 0.4s; text-align: left; }
        .promo-card:hover { transform: translateY(-12px); }
        .promo-card img { width: 100%; height: 320px; object-fit: cover; }
        .promo-content { padding: 35px; }
        .ship-stats { display: flex; gap: 20px; margin-bottom: 20px; font-size: 12px; font-weight: bold; color: var(--light-blue); text-transform: uppercase; letter-spacing: 1px; }
        .ship-stats span { background: #eef3f9; padding: 4px 10px; border-radius: 4px; }
        .promo-content h4 { font-size: 24px; color: var(--navy); margin-bottom: 10px; }
        .promo-content p { color: #666; line-height: 1.6; margin-bottom: 25px; }
        .btn-view { display: inline-block; background: var(--navy); color: white; padding: 14px 30px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: 0.3s; font-size: 14px; text-transform: uppercase; }

        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; }
        .footer-links { margin-bottom: 25px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; }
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
                    <a href="#" class="nav-link">Cruise with Seavia</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Explore Seavia</h4>
                            <a href="whyseavia.php">Why Cruise with Seavia</a>
                            <a href="#">What's Included</a>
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
                            <a href="#">Seavia Destiny</a>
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
                <li class="nav-item"><a href="alreadybooked.php" class="nav-link">Already Booked</a></li>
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

<section class="ships-hero">
    <h2>Meet Our Fleet</h2>
    <p>Engineering marvels designed specifically for the ultimate Philippine voyage.</p>
</section>

<section class="section-container">
    <div class="promo-grid">
        <div class="promo-card">
            <img src="ship_adventure.jpg" alt="Seavia Adventure">
            <div class="promo-content">
                <div class="ship-stats"><span>Capacity: 2,500 Guests</span><span>Class: Flagship</span></div>
                <h4>Seavia Adventure</h4>
                <p>The flagship of our fleet, featuring the largest infinity pool in the region.</p>
                <a href="seavia_adventure.php" class="btn-view">View Deck Plans</a>
            </div>
        </div>

        <div class="promo-card">
            <img src="ship_destiny.jpg" alt="Seavia Destiny">
            <div class="promo-content">
                <div class="ship-stats">
                    <span>Capacity: 1,800 Guests</span>
                    <span>Class: Horizon Elite</span>
                </div>
                <h4>Seavia Destiny</h4>
                <p>Designed for intimate luxury, featuring a sprawling two-story spa, exclusive adult-only lounges, and fine dining terraces.</p>
                <a href="seavia_destiny.php" class="btn-view">View Deck Plans</a>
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