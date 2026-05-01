<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seavia Destiny | Our Ships | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-dark: rgba(9, 29, 54, 0.85);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --gold: #d4af37;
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

        /* --- DESTINY SPECIFIC CONTENT --- */
        .destiny-hero { 
            height: 80vh; 
            background: linear-gradient(rgba(0,0,0,0.2), rgba(9, 29, 54, 0.6)), url('destiny_hero_bg.jpg'); 
            background-size: cover; 
            background-position: center; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            color: white; 
            text-align: center;
        }
        .destiny-hero h2 { font-size: 72px; font-weight: 900; letter-spacing: 5px; text-shadow: 0 5px 15px rgba(0,0,0,0.5); }
        .destiny-hero p { font-size: 18px; letter-spacing: 2px; text-transform: uppercase; margin-top: 10px; color: var(--gold); font-weight: 700; }

        .intro-block { padding: 80px 15%; text-align: center; background: #fff; }
        .intro-block h3 { font-size: 32px; color: var(--navy); margin-bottom: 20px; }
        .intro-block p { font-size: 18px; line-height: 1.8; color: #555; }

        .ship-feature { display: flex; align-items: center; padding: 60px 10%; gap: 50px; }
        .ship-feature:nth-child(even) { flex-direction: row-reverse; background: #eef3f9; }
        .feature-img { flex: 1; }
        .feature-img img { width: 100%; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .feature-text { flex: 1; }
        .feature-text h4 { font-size: 28px; color: var(--navy); margin-bottom: 15px; text-transform: uppercase; }
        .feature-text p { font-size: 16px; line-height: 1.6; color: #666; margin-bottom: 25px; }

        .feature-btn { 
            display: inline-block;
            padding: 12px 30px;
            background-color: var(--navy);
            color: var(--white);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 4px;
            transition: 0.3s ease;
            border: 2px solid var(--navy);
        }
        .feature-btn:hover {
            background-color: transparent;
            color: var(--navy);
        }

        .stats-bar { background: var(--navy); color: white; padding: 40px 10%; display: flex; justify-content: space-around; text-align: center; }
        .stat-item h5 { font-size: 24px; color: var(--gold); }
        .stat-item p { font-size: 12px; text-transform: uppercase; opacity: 0.8; }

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

<section class="destiny-hero">
    <h2>SEAVIA DESTINY</h2>
    <p>Embrace Your Legendary Journey</p>
</section>

<section class="intro-block">
    <h3>A Tale of Two Sides</h3>
    <p>Inspired by the duality of every great legend, the Seavia Destiny invites you to explore a world where heroics meet mystery.</p>
</section>

<section class="stats-bar">
    <div class="stat-item"><h5>1,250</h5><p>Staterooms</p></div>
    <div class="stat-item"><h5>4,000</h5><p>Max Guests</p></div>
    <div class="stat-item"><h5>1,555</h5><p>Crew Members</p></div>
    <div class="stat-item"><h5>144,000</h5><p>Gross Tonnage</p></div>
</section>

<section class="ship-feature">
    <div class="feature-img"><img src="destiny_dining.jpg" alt="Specialty Dining"></div>
    <div class="feature-text">
        <h4>The Pantheon Dining Room</h4>
        <p>Step into a realm of culinary brilliance. Inspired by the great halls of legends, our main dining room offers a rotating menu of world-class flavors.</p>
        <a href="dining.php" class="feature-btn">Explore Dining</a>
    </div>
</section>

<section class="ship-feature">
    <div class="feature-img"><img src="destiny_entertainment.jpg" alt="Entertainment"></div>
    <div class="feature-text">
        <h4>Mystic Manor Lounge</h4>
        <p>For those who prefer the darker side of elegance, the Mystic Manor offers handcrafted cocktails in a setting of Victorian mystery and intrigue.</p>
        <a href="entertainment.php" class="feature-btn">View Entertainment</a>
    </div>
</section>

<section class="ship-feature">
    <div class="feature-img"><img src="destiny_pool.jpg" alt="Pool Deck"></div>
    <div class="feature-text">
        <h4>The Hero's Harbor</h4>
        <p>A sprawling water park on the top deck featuring the "Destiny Drop," our most thrilling slide yet. Families can enjoy multiple pools and a splash zone.</p>
        <a href="pool.php" class="feature-btn">See Pool Deck</a>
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