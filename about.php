<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seavia Cruise Line | About Us</title>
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
        body { background-color: #f4f7f9; color: #333; line-height: 1.6; display: flex; flex-direction: column; min-height: 100vh; }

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

        .hero-banner { 
            position: relative; 
            height: 400px; 
            background: url('about_hero.jpg') center/cover no-repeat; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            text-align: center;
        }
        .hero-banner h1 { 
            color: white; 
            font-size: 60px; 
            text-transform: uppercase; 
            font-weight: 900; 
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5); 
        }

        .ownership-bar { background: #fff; padding: 15px; text-align: center; font-size: 13px; font-weight: 600; border-bottom: 1px solid #eee; }

        .story-section { background: var(--navy); color: white; padding: 60px 10%; text-align: center; }
        .story-section h2 { font-size: 28px; margin-bottom: 30px; letter-spacing: 1px; text-transform: uppercase; }
        .story-section p { font-size: 14px; margin-bottom: 20px; opacity: 0.9; max-width: 1000px; margin-left: auto; margin-right: auto; }

        .vessel-image { width: 100%; height: 500px; background: url('cruise_ship_landscape.jpg') center/cover no-repeat; }

        .vision-mission-container { display: flex; gap: 30px; padding: 60px 10%; background: #fff; }
        .vm-box { flex: 1; text-align: center; }
        .vm-box h3 { font-size: 24px; margin-bottom: 20px; text-transform: uppercase; color: #000; }
        .vm-content { background: var(--navy); color: white; padding: 40px; border-radius: 5px; min-height: 250px; display: flex; align-items: center; font-size: 14px; }

        .values-section { padding: 40px 10% 80px; background: #fff; }
        .values-section h2 { font-size: 28px; margin-bottom: 30px; text-transform: uppercase; }
        .values-list { list-style: none; }
        .values-list li { margin-bottom: 15px; font-size: 14px; color: #444; }
        .values-list b { color: #000; }

        footer { background: var(--navy); color: white; padding: 40px 10%; text-align: center; }
        .footer-links { margin-bottom: 20px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; transition: 0.3s; }
        .footer-links a:hover { opacity: 1; color: var(--light-blue); }
        footer p { font-size: 11px; opacity: 0.5; text-transform: uppercase; letter-spacing: 1px; }

        @media (max-width: 850px) {
            .vision-mission-container { flex-direction: column; }
            .hero-banner h1 { font-size: 40px; }
        }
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

<section class="hero-banner">
    <h1>About Us</h1>
</section>

<div class="ownership-bar">
    Seavia Cruise Line is owned and operated by RoChrFharJoe Partners, Inc. International Representative for Philippines, Seavia Cruise Group.
</div>

<section class="story-section">
    <h2>THE SEAVIA STORY: BRIDGING HORIZONS THROUGH INNOVATION</h2>
    <p>For years, Seavia has stood as a hallmark of excellence in the specialized craft of maritime technology and digital travel architecture. With a profound commitment to modernizing how travelers connect with the world's most iconic waters, we provide a sophisticated Global Cruise Booking System—a digital gateway designed to embody the spirit of seamless, continent-to-ocean exploration.</p>
    <p>Our platform serves as a premier international collection, featuring a meticulously curated selection of world-class itineraries and maritime packages. Every element is engineered to bridge the distance between your home and the globe's most celebrated destinations, ensuring that the journey begins long before the ship leaves the dock. We take immense pride in our specialized focus; to us, an international booking is more than a transaction—it is a promise of global convenience, borderless adventure, and unwavering reliability.</p>
    
    <h4 style="margin-top:30px; font-size:18px; color: #fff;">Our Visionary Foundation</h4>
    <p>Under the strategic leadership of our founders—Roxanne Mae, Christine, Fharrest Jun, and Joeros Bert—operating as RCFJ Maritime Ventures, we have bridged the gap between complex international maritime logistics and the modern explorer. By blending world-class technology with a deep understanding of global travel standards, we ensure that premium voyages to the Mediterranean, the Caribbean, and beyond are accessible to every traveler.</p>
    
    <h4 style="margin-top:30px; font-size:18px; color: #fff;">A Movement in Global Maritime Tourism</h4>
    <p>At Seavia, we are more than a software solution; we are a movement dedicated to the flourishing of international maritime tourism. We believe in empowering the global travel community by providing a dedicated, secure, and world-competitive booking ecosystem. By streamlining the path to the world's great ports, we make securing your passage across the deep blue simpler, faster, and more inspiring than ever before.</p>
</section>

<div class="vessel-image"></div>

<section class="vision-mission-container">
    <div class="vm-box">
        <h3>Vision</h3>
        <div class="vm-content">
            To be the premier digital gateway of Philippine maritime travel, transforming the archipelago into a world-class cruise destination where every island is reachable through a single, seamless click.
        </div>
    </div>
    <div class="vm-box">
        <h3>Mission</h3>
        <div class="vm-content">
            To empower Filipino travelers and the maritime industry by providing a secure, innovative, and user-centric Cruise Booking System. We are dedicated to bridging the gap between local exploration and global standards, ensuring that every journey booked through our platform is defined by reliability, accessibility, and the spirit of adventure.
        </div>
    </div>
</section>

<section class="values-section">
    <h2>Our Core Values: The SEAVIA Way</h2>
    <p style="margin-bottom: 20px;">To uphold the standards set by RCFJ Maritime Ventures, we navigate by these five guiding principles:</p>
    <ul class="values-list">
        <li><b>• Seamless Innovation-</b> We relentlessly refine our digital platform to eliminate friction, making complex maritime booking feel effortless for every user.</li>
        <li><b>• Empowerment-</b> We champion the local travel community, providing the tools and access necessary for every Filipino to explore our vast naval heritage.</li>
        <li><b>• Authenticity-</b> Like the sea itself, we operate with transparency. We build trust through honest pricing, reliable service, and a genuine passion for travel.</li>
        <li><b>• Vanguard Leadership-</b> Led by our founders, we take a proactive role in shaping the future of Philippine maritime tourism through bold ideas and ethical business.</li>
        <li><b>• Integrity-</b> We prioritize the security of our travelers' data and the reliability of their passage, ensuring a safe harbor for every digital transaction.</li>
        <li><b>• Archipelagic Pride-</b> We celebrate the unique beauty of the Philippines, designing our systems to highlight and support our local ports and coastal economies.</li>
    </ul>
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