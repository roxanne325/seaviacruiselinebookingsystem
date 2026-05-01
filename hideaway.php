<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Hideaway | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --text-gray: #555;
            --sidebar-blue: #e8f4f8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #0076a3; background: linear-gradient(to bottom, #0096cc 0%, #005c80 100%); min-height: 100vh; color: #333; }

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

        .page-wrapper { padding: 20px 5%; }
        .breadcrumb { color: white; font-size: 14px; margin-bottom: 15px; display: flex; align-items: center; gap: 5px; }
        .breadcrumb a { color: white; text-decoration: none; font-weight: bold; }

        .main-card { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); max-width: 1100px; margin: 0 auto; }
        
        .header-section h1 { font-size: 36px; color: #444; font-weight: 300; margin-bottom: 25px; }

        .hero-layout { display: flex; gap: 30px; margin-bottom: 30px; }
        .hero-image { flex: 2.5; border-radius: 8px; overflow: hidden; height: 400px; }
        .hero-image img { width: 100%; height: 100%; object-fit: cover; }
        
        .hero-sidebar { flex: 1; background: var(--sidebar-blue); padding: 25px; border-radius: 10px; color: #005c80; }
        .sidebar-group { margin-bottom: 20px; }
        .sidebar-group h3 { font-size: 16px; margin-bottom: 8px; font-weight: 700; color: #004a66; }
        .sidebar-group p, .sidebar-group a { font-size: 15px; color: #0076a3; text-decoration: none; display: block; margin-bottom: 4px; line-height: 1.4; }
        .sidebar-group span { font-size: 14px; color: #555; display: block; }

        .intro-text { font-size: 18px; color: var(--text-gray); margin-bottom: 40px; line-height: 1.6; }

        .content-grid { display: flex; gap: 40px; }
        .left-content { flex: 2; }
        .right-content { flex: 1; display: flex; flex-direction: column; gap: 20px; border-left: 1px solid #eee; padding-left: 40px; }

        .sub-activity { display: flex; gap: 20px; }
        .sub-activity img { width: 180px; height: 110px; object-fit: cover; border-radius: 4px; flex-shrink: 0; }
        .sub-activity h4 { font-size: 18px; color: #004a66; margin-bottom: 8px; }
        .sub-activity p { font-size: 14px; line-height: 1.5; color: #666; }
        .read-more { color: #0076a3; text-decoration: none; font-weight: bold; cursor: pointer; }

        .action-item { display: flex; align-items: center; gap: 10px; font-size: 18px; color: #004a66; text-decoration: none; font-weight: 600; }
        .action-item:hover { color: var(--light-blue); }
        .action-item i { font-style: normal; font-size: 22px; }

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

<div class="page-wrapper">
    <div class="breadcrumb">
        🏠 <a href="index.php">Home</a> › <a href="youthclubs.php">Onboard Activities</a>
    </div>

    <div class="main-card">
        <div class="header-section">
            <h1>The Hideaway</h1>
        </div>

        <div class="hero-layout">
            <div class="hero-image">
                <img src="hideaway.jpg" alt="The Hideaway Lounge">
            </div>
            <div class="hero-sidebar">
                <div class="sidebar-group">
                    <h3>Ship Locations</h3>
                    <a href="#">Seavia Adventure</a>
                    <a href="#">Seavia Destiny</a>
                </div>
                <div class="sidebar-group">
                    <h3>Experience Type</h3>
                    <span>Youth Clubs, Sports & Recreation</span>
                </div>
                <div class="sidebar-group">
                    <h3>Good For</h3>
                    <span>Teens, Tweens</span>
                </div>
            </div>
        </div>

        <div class="intro-text">
            Discover a chill hangout to relax, socialize, listen to music, sing karaoke and more.
        </div>

        <div class="content-grid">
            <div class="left-content">
                <div class="sub-activity">
                    <img src="hideaway.jpg" alt="Social on the High Seas">
                    <div>
                        <h4>Social on the High Seas</h4>
                        <p>Older teens and young adults can enjoy this stylish club on the Seavia Wish, Seavia Treasure and Seavia Destiny! <span class="read-more">Read More</span></p>
                    </div>
                </div>
            </div>
            <div class="right-content">
                <a href="#" class="action-item">
                    <i>⚓</i> Deck Plans
                </a>
                <a href="#" class="action-item">
                    <i>🔗</i> SHARE
                </a>
            </div>
        </div>
    </div>
</div>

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