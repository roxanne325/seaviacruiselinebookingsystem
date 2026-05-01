<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seavia Cruise Line | Plan Your Vacation</title>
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

        /* --- DESTINATIONS GRID (Updated to match picture) --- */
        .section-container { padding: 60px 5%; text-align: center; background-color: #f4f7f9; }
        .section-container h3 { font-size: 28px; color: var(--navy); margin-bottom: 40px; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; }
        
        .promo-grid { 
            display: grid; 
            grid-template-columns: repeat(6, 1fr); 
            gap: 15px; 
            max-width: 1400px; 
            margin: 0 auto; 
        }

        .promo-card { 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.05); 
            transition: 0.3s; 
            text-decoration: none; 
            display: flex;
            flex-direction: column;
            color: inherit; 
        }
        .promo-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        .promo-card img { width: 100%; height: 180px; object-fit: cover; }
        
        .promo-content { padding: 20px 15px; flex-grow: 1; display: flex; flex-direction: column; justify-content: flex-start; }
        .promo-content h4 { font-size: 14px; color: var(--navy); margin-bottom: 10px; text-transform: uppercase; font-weight: 800; }
        .promo-content p { color: #777; font-size: 11px; line-height: 1.5; }

        /* Responsive grid for smaller screens */
        @media (max-width: 1100px) { .promo-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 600px) { .promo-grid { grid-template-columns: repeat(1, 1fr); } }

        /* --- FOOTER --- */
        footer { background: var(--navy); color: white; padding: 40px 10% 30px; text-align: center; }
        .footer-links { margin-bottom: 20px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; transition: 0.3s; }
        .footer-links a:hover { opacity: 1; color: var(--light-blue); }
        footer p { font-size: 10px; opacity: 0.5; margin-top: 15px; text-transform: uppercase; letter-spacing: 1px; }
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

<section class="section-container" id="packages">
    <h3>AVAILABLE DESTINATIONS</h3>
    <div class="promo-grid">
        <!-- 1. The Bahamas -->
        <a href="bahamascruise.php" class="promo-card">
            <img src="bahamas.jpg" alt="The Bahamas" onerror="this.src='hero_bg.jpg'">
            <div class="promo-content">
                <h4>THE BAHAMAS</h4>
                <p>Tropical breezes and turquoise waters await in Nassau and Seavia's private island paradise.</p>
            </div>
        </a>

        <!-- 2. Caribbean -->
        <a href="#" class="promo-card">
            <img src="caribbean.jpg" alt="Caribbean" onerror="this.src='hero_bg.jpg'">
            <div class="promo-content">
                <h4>CARIBBEAN</h4>
                <p>Sail to exotic islands filled with sun-drenched beaches and vibrant cultures.</p>
            </div>
        </a>

        <!-- 3. Europe -->
        <a href="#" class="promo-card">
            <img src="europe.jpg" alt="Europe" onerror="this.src='hero_bg.jpg'">
            <div class="promo-content">
                <h4>EUROPE</h4>
                <p>Explore the history and majesty of the Mediterranean, Northern Europe, and the Greek Isles.</p>
            </div>
        </a>

        <!-- 4. Alaska -->
        <a href="#" class="promo-card">
            <img src="alaska.jpg" alt="Alaska" onerror="this.src='hero_bg.jpg'">
            <div class="promo-content">
                <h4>ALASKA</h4>
                <p>Witness breathtaking glaciers, majestic whales, and the rugged beauty of the Great Land.</p>
            </div>
        </a>

        <!-- 5. Bermuda -->
        <a href="#" class="promo-card">
            <img src="bermuda.jpg" alt="Bermuda" onerror="this.src='hero_bg.jpg'">
            <div class="promo-content">
                <h4>BERMUDA</h4>
                <p>Pink sand beaches and world-class golf courses await in this charming Atlantic retreat.</p>
            </div>
        </a>

        <!-- 6. Mexico -->
        <a href="#" class="promo-card">
            <img src="mexico.jpg" alt="Mexico" onerror="this.src='hero_bg.jpg'">
            <div class="promo-content">
                <h4>MEXICO</h4>
                <p>Experience the spirit of the Mexican Riviera with colorful ports and exciting adventures.</p>
            </div>
        </a>
    </div>
</section>

<footer>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="plancruise.php">Destinations</a>
        <a href="contact.php">Contact</a>
    </div>
    <p>© 2026 SEAVIA CRUISE LINE PH. ALL RIGHTS RESERVED.</p>
</footer>

</body>
</html>