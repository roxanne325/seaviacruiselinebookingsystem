<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seavia Cruise Line | What's Included</title>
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

        .hero { height: 60vh; position: relative; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center; background-image: url('hero2.jpg'); background-size: cover; background-position: center; }
        .hero::before { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); z-index: 1; }
        .hero h2 { position: relative; z-index: 2; font-size: 50px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; }

        .section-container { padding: 80px 10%; text-align: center; }
        .section-container h3 { font-size: 32px; color: var(--navy); margin-bottom: 40px; text-transform: uppercase; letter-spacing: 1px; }
        .promo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        
        .promo-card { 
            background: white; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.08); 
            transition: 0.3s; 
            text-align: left; 
            display: flex; 
            flex-direction: column; 
        }
        .promo-card:hover { transform: translateY(-10px); }
        .promo-card img { width: 100%; height: 250px; object-fit: cover; }
        
        .promo-content { padding: 30px; flex-grow: 1; }
        .promo-content h4 { font-size: 20px; color: var(--navy); margin-bottom: 12px; text-transform: uppercase; }
        .promo-content p { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 15px; }
        .promo-content ul { list-style: none; margin-bottom: 20px; }
        .promo-content ul li { font-size: 13px; color: #555; padding: 4px 0; display: flex; align-items: center; gap: 8px; }
        .promo-content ul li::before { content: "⚓"; color: var(--light-blue); font-size: 10px; }

        .btn-container { padding: 0 30px 30px; display: flex; justify-content: center; }
        .find-btn { 
            background-color: var(--light-blue); 
            color: var(--white); 
            text-decoration: none; 
            padding: 10px 25px; 
            border-radius: 5px; 
            font-size: 12px; 
            font-weight: 700; 
            text-transform: uppercase; 
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .find-btn:hover { background-color: var(--navy); }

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
                    <a href="#" class="nav-link">Cruise with Seavia</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Explore Seavia</h4>
                            <a href="whyseavia.php">Why Cruise with Seavia</a>
                            <a href="whatsincluded.php">What's Included</a>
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

<section class="hero">
    <h2>What's Included</h2>
</section>

<section class="section-container">
    <h3>The Magic is Included</h3>
    <p style="max-width: 800px; margin: 0 auto 50px; color: #666;">Experience world-class service, gourmet dining, and unforgettable entertainment—all part of your Seavia Cruise Line vacation.</p>
    
    <div class="promo-grid">
        
        <div class="promo-card">
            <img src="dining2.jpg" alt="Dining">
            <div class="promo-content">
                <h4>Gourmet Dining</h4>
                <p>Savor diverse flavors at our themed restaurants with world-class service.</p>
                <ul>
                    <li>Full breakfast, lunch, and dinner</li>
                    <li>24-hour room service</li>
                    <li>Casual poolside snacks</li>
                    <li>Soft drinks, tea, and coffee</li>
                </ul>
            </div>
            <div class="btn-container">
                <a href="dining.php" class="find-btn">Learn More</a>
            </div>
        </div>

        <div class="promo-card">
            <img src="entertainment2.jpg" alt="Entertainment">
            <div class="promo-content">
                <h4>Full Entertainment</h4>
                <p>From Broadway-caliber shows to late-night deck parties under the stars.</p>
                <ul>
                    <li>Live musical performances</li>
                    <li>Movie screenings at sea</li>
                    <li>Nightclubs and lounges</li>
                    <li>Themed deck celebrations</li>
                </ul>
            </div>
            <div class="btn-container">
                <a href="entertainment.php" class="find-btn">Learn More </a>
            </div>
        </div>

        <div class="promo-card">
            <img src="room2.jpg" alt="Rooms">
            <div class="promo-content">
                <h4>Staterooms & Suites</h4>
                <p>Your sanctuary at sea, designed for relaxation and ultimate comfort.</p>
                <ul>
                    <li>Twice-daily housekeeping</li>
                    <li>Premium bath amenities</li>
                    <li>In-room entertainment</li>
                    <li>Spacious family layouts</li>
                </ul>
            </div>
            <div class="btn-container">
                <a href="stateroomsoverview.php" class="find-btn">Learn More </a>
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