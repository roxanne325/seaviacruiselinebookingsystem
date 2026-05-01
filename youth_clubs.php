<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Youth Clubs | Seavia Cruise Line</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .breadcrumb-container {
            background: linear-gradient(to bottom, #4facfe 0%, #3bc4e6 100%);
            padding: 15px 10% 5px;
        }
        .home-breadcrumb {
            display: inline-flex;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .home-breadcrumb i {
            margin-right: 5px;
            font-size: 14px;
        }
        .home-breadcrumb:hover {
            text-decoration: underline;
        }

        .guide-header { 
            background: linear-gradient(to bottom, #3bc4e6 0%, #00f2fe 100%); 
            padding: 10px 10% 40px; 
            text-align: left; 
        }
        .guide-header h2 { font-size: 36px; color: white; text-shadow: 1px 1px 4px rgba(0,0,0,0.2); margin-bottom: 5px; }
        .guide-header p { font-size: 16px; color: white; font-weight: 600; }

        .filter-bar { background: #2c3e50; padding: 15px 10%; display: flex; align-items: center; border-radius: 5px 5px 0 0; margin: 20px 10% 0; }
        .filter-item { flex: 1; border-right: 1px solid rgba(255,255,255,0.2); padding: 0 15px; }
        .filter-item:last-child { border-right: none; }
        .filter-item label { display: block; color: #fff; font-size: 12px; font-weight: bold; margin-bottom: 4px; }
        .filter-item select { width: 100%; background: transparent; color: #fff; border: none; font-size: 14px; outline: none; cursor: pointer; }
        .filter-item select option { color: #333; }

        .results-meta { display: flex; justify-content: space-between; align-items: center; padding: 15px 10%; background: #fff; border-bottom: 1px solid #eee; margin: 0 10%; }
        .results-count { font-size: 14px; font-weight: bold; color: #555; }
        .sort-by { font-size: 12px; color: #777; }
        .sort-by select { padding: 4px; border: 1px solid #ccc; border-radius: 4px; }

        .activity-list { padding: 0 10% 60px; background: #fff; margin: 0 10%; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .activity-link { text-decoration: none; color: inherit; display: block; }
        .activity-card { display: flex; gap: 25px; padding: 25px 0; border-bottom: 1px solid #eee; transition: background 0.2s; }
        .activity-card:hover { background-color: #f9f9f9; }
        .activity-card:hover .activity-arrow { color: var(--light-blue); transform: translateX(5px); }

        .activity-image { width: 220px; height: 130px; overflow: hidden; border-radius: 4px; flex-shrink: 0; }
        .activity-image img { width: 100%; height: 100%; object-fit: cover; }
        
        .activity-info { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .activity-info h4 { font-size: 20px; color: var(--navy); margin-bottom: 4px; }
        .activity-info .category { font-size: 12px; color: #666; margin-bottom: 6px; }
        .activity-info .ships { font-size: 12px; color: #888; font-style: italic; }

        .activity-arrow { display: flex; align-items: center; padding: 0 10px; color: #ddd; font-size: 28px; transition: 0.3s; font-weight: 200; }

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
                <li class="nav-item"><a href="#" class="nav-link">My Bookings</a></li>
                <li class="nav-item"><a href="#" class="nav-link">Help</a></li>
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

<div class="breadcrumb-container">
    <a href="index.php" class="home-breadcrumb">
        <i class="fa-solid fa-house"></i> Home
    </a>
</div>

<div class="guide-header">
    <h2>Youth Clubs</h2>
    <p>Themed play spaces for kids overflowing with Seavia magic</p>
</div>

<div class="filter-bar">
    <div class="filter-item">
        <label>Experience Type</label>
        <select><option>Youth Clubs</option></select>
    </div>
    <div class="filter-item">
        <label>Ships</label>
        <select><option>Any Ship</option></select>
    </div>
    <div class="filter-item">
        <label>Good For</label>
        <select><option>Any Age</option></select>
    </div>
</div>

<div class="results-meta">
    <span class="results-count">6 Results</span>
    <span class="sort-by">Sort By <select><option>Seavia Picks</option></select></span>
</div>

<section class="activity-list">
    <a href="hideaway.php" class="activity-link">
        <div class="activity-card">
            <div class="activity-image"><img src="hideaway.jpg" alt="The Hideaway"></div>
            <div class="activity-info">
                <h4>The Hideaway</h4>
                <span class="category">Sports & Recreation, Youth Clubs</span>
                <p class="ships">Seavia Wish, Seavia Treasure, Seavia Destiny</p>
            </div>
            <div class="activity-arrow">›</div>
        </div>
    </a>

    <a href="oceaneer-club.php" class="activity-link">
        <div class="activity-card">
            <div class="activity-image"><img src="oceaneer_club.jpg" alt="Oceaneer Club"></div>
            <div class="activity-info">
                <h4>Seavia's Oceaneer Club</h4>
                <span class="category">Character Experiences, Youth Clubs</span>
                <p class="ships">Seavia Magic, Seavia Wonder, Seavia Dream, Seavia Fantasy, Seavia Wish, Seavia Treasure, Seavia Adventure, Seavia Destiny</p>
            </div>
            <div class="activity-arrow">›</div>
        </div>
    </a>

    <a href="oceaneer-lab.php" class="activity-link">
        <div class="activity-card">
            <div class="activity-image"><img src="oceaneer_lab.jpg" alt="Oceaneer Lab"></div>
            <div class="activity-info">
                <h4>Seavia's Oceaneer Lab</h4>
                <span class="category">Character Experiences, Youth Clubs</span>
                <p class="ships">Seavia Magic, Seavia Wonder, Seavia Dream, Seavia Fantasy</p>
            </div>
            <div class="activity-arrow">›</div>
        </div>
    </a>

    <a href="edge.php" class="activity-link">
        <div class="activity-card">
            <div class="activity-image"><img src="edge.jpg" alt="Edge"></div>
            <div class="activity-info">
                <h4>Edge</h4>
                <span class="category">Sports & Recreation, Youth Clubs</span>
                <p class="ships">Seavia Magic, Seavia Wonder, Seavia Dream, Seavia Fantasy, Seavia Wish, Seavia Treasure, Seavia Adventure, Seavia Destiny</p>
            </div>
            <div class="activity-arrow">›</div>
        </div>
    </a>

    <a href="vibe.php" class="activity-link">
        <div class="activity-card">
            <div class="activity-image"><img src="vibe.jpg" alt="Vibe"></div>
            <div class="activity-info">
                <h4>Vibe</h4>
                <span class="category">Youth Clubs</span>
                <p class="ships">Seavia Magic, Seavia Wonder, Seavia Dream, Seavia Fantasy, Seavia Wish, Seavia Treasure, Seavia Adventure, Seavia Destiny</p>
            </div>
            <div class="activity-arrow">›</div>
        </div>
    </a>

    <a href="nursery.php" class="activity-link">
        <div class="activity-card" style="border: none;">
            <div class="activity-image"><img src="nursery.jpg" alt="Nursery"></div>
            <div class="activity-info">
                <h4>"it's a small world" nursery!</h4>
                <span class="category">Youth Clubs</span>
                <p class="ships">Seavia Magic, Seavia Wonder, Seavia Dream, Seavia Fantasy, Seavia Wish, Seavia Treasure, Seavia Adventure, Seavia Destiny</p>
            </div>
            <div class="activity-arrow">›</div>
        </div>
    </a>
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