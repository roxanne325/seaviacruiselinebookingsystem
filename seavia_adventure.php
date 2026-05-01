<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seavia Adventure | Our Ships | Seavia Cruise Line</title>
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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #ffffff; overflow-x: hidden; color: #333; }

        /* --- NAVIGATION (EXACT MATCH) --- */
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

        /* --- SHIP DETAIL CONTENT --- */
        .ship-hero { 
            height: 75vh; 
            background: linear-gradient(rgba(0,0,0,0.1), rgba(9, 29, 54, 0.7)), url('adventure_hero.jpg'); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat;
            display: flex; 
            align-items: flex-end; 
            padding: 80px 10%; 
            color: white; 
        }
        .ship-hero-text { text-shadow: 2px 2px 15px rgba(0,0,0,0.6); }
        .ship-hero-text h1 { font-size: 72px; font-weight: 900; text-transform: uppercase; letter-spacing: 4px; line-height: 1; margin: 0; }
        .ship-hero-text p { font-size: 18px; margin-bottom: 10px; font-weight: 700; letter-spacing: 3px; color: var(--accent-gold); text-transform: uppercase; }

        .ship-intro { padding: 80px 15%; text-align: center; background: #fff; }
        .ship-intro h2 { font-size: 32px; color: var(--navy); margin-bottom: 25px; text-transform: uppercase; }
        .ship-intro p { font-size: 18px; line-height: 1.8; color: #555; margin-bottom: 30px; }

        .info-strip { background: #f0f4f8; padding: 30px 10%; display: flex; justify-content: space-around; border-top: 1px solid #ddd; border-bottom: 1px solid #ddd; }
        .info-item { text-align: center; }
        .info-item span { display: block; font-size: 12px; text-transform: uppercase; color: #888; font-weight: bold; letter-spacing: 1px; }
        .info-item strong { font-size: 20px; color: var(--navy); }

        .content-section { display: flex; align-items: center; gap: 60px; padding: 80px 10%; }
        .content-section:nth-child(even) { flex-direction: row-reverse; background-color: #f9f9f9; }
        .content-img { flex: 1.2; }
        .content-img img { width: 100%; border-radius: 12px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); }
        .content-text { flex: 0.8; }
        .content-text h3 { font-size: 28px; color: var(--navy); margin-bottom: 20px; text-transform: uppercase; }
        .content-text p { font-size: 16px; line-height: 1.7; color: #666; margin-bottom: 25px; }

        .btn-action { display: inline-block; padding: 15px 35px; background: var(--navy); color: white; text-decoration: none; border-radius: 4px; font-weight: bold; text-transform: uppercase; font-size: 13px; transition: 0.3s; }
        .btn-action:hover { background: var(--light-blue); }

        /* --- FOOTER (CONSISTENT) --- */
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

<section class="ship-hero">
    <div class="ship-hero-text">
        <p>The Flagship Experience</p>
        <h1>Seavia Adventure</h1>
    </div>
</section>

<section class="ship-intro">
    <h2>Where Your Journey Begins</h2>
    <p>The Seavia Adventure is more than a ship—it's a floating masterpiece of engineering and hospitality. Designed specifically to navigate the crystal waters of Southeast Asia, it offers a perfect blend of luxury, family fun, and breathtaking views from every deck.</p>
    <a href="viewcruisesadventure.php" class="btn-action">View Cruises</a>
</section>

<section class="info-strip">
    <div class="info-item"><span>Passenger Capacity</span><strong>2,500 Guests</strong></div>
    <div class="info-item"><span>Gross Tonnage</span><strong>140,000 Tons</strong></div>
    <div class="info-item"><span>Number of Decks</span><strong>14 Decks</strong></div>
    <div class="info-item"><span>Total Crew</span><strong>1,200 Professionals</strong></div>
</section>

<section class="content-section">
    <div class="content-img"><img src="adventure_entertainment.jpg" alt="Entertainment"></div>
    <div class="content-text">
        <h3>World-Class Entertainment</h3>
        <p>From Broadway-caliber performances in our grand theater to live acoustic sets at the sunset lounge, the Seavia Adventure brings culture and excitement to life. Don't miss our signature "Island Glow" night party under the stars.</p>
        <a href="entertainment.php" class="btn-action">View All Shows</a>
    </div>
</section>

<section class="content-section">
    <div class="content-img"><img src="adventure_dining.jpg" alt="Dining"></div>
    <div class="content-text">
        <h3>Cuisine of the Seas</h3>
        <p>Indulge in a culinary journey featuring fresh seafood, local Filipino delicacies, and international gourmet dishes. With 7 unique dining venues, every meal is an adventure for your taste buds.</p>
        <a href="dining.php" class="btn-action">Explore Dining</a>
    </div>
</section>

<section class="content-section">
    <div class="content-img"><img src="adventure_pools.jpg" alt="Pools"></div>
    <div class="content-text">
        <h3>The Infinity Horizon</h3>
        <p>Dive into our signature infinity pool that makes you feel one with the ocean. Featuring a glass-bottom section and multiple whirlpools, it's the ultimate spot to relax as we sail toward Palawan or Boracay.</p>
        <a href="pool.php" class="btn-action">Deck Activities</a>
    </div>
</section>

<section class="content-section">
    <div class="content-img"><img src="adventure_rooms.jpg" alt="Staterooms"></div>
    <div class="content-text">
        <h3>Luxury Staterooms</h3>
        <p>Retreat to spacious staterooms designed with tropical elegance. Whether you choose a balcony suite with panoramic ocean views or a cozy family stateroom, comfort is our top priority.</p>
        <a href="stateroomsoverview.php" class="btn-action">View Staterooms</a>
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