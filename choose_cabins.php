<?php
session_start();
// Database connection
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Dynamic Data Setup
$cruise_name = "7-Night Alaskan Cruise from Vancouver";
$ship_name = "Seavia Adventure";
$departure_port = "Vancouver (British Columbia), Canada";
$dates = "June 4 - 11, 2026";
$price_usd = 3662;
$price_php = 219654;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cruise Details | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --btn-blue: #00a3c8; 
            --text-gray: #555;
            --border-light: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #ffffff; color: #333; line-height: 1.6; }

        header { position: sticky; top: 0; z-index: 1000; background-color: var(--navy); box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .main-nav { padding: 0 40px; display: flex; justify-content: space-between; align-items: center; height: 80px; }
        .logo-section { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--white); }
        .logo-text h1 { font-size: 18px; letter-spacing: 1px; font-weight: 900; margin: 0; }
        .logo-text span { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; opacity: 0.9; }
        
        .nav-menu { display: flex; list-style: none; gap: 15px; }
        .nav-link { color: var(--white); text-decoration: none; font-weight: 600; font-size: 12px; text-transform: uppercase; transition: 0.2s; }

        .hero-banner { 
            width: 100%; 
            height: 480px; 
            background: linear-gradient(rgba(0,0,0,0.2), transparent), url('https://images.unsplash.com/photo-1534329535363-2f470081d763?auto=format&fit=crop&q=80&w=1600') center/cover;
            position: relative;
        }
        .back-nav { position: absolute; top: 20px; left: 5%; }
        .back-nav a { color: white; text-decoration: none; font-weight: bold; text-shadow: 1px 1px 5px rgba(0,0,0,0.7); }

        .info-container { padding: 40px 10%; display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border-light); }
        .title-area h2 { font-size: 34px; color: var(--navy); margin-bottom: 5px; }
        .title-area p { font-size: 14px; color: var(--text-gray); font-weight: 500; }

        .pricing-area { text-align: right; }
        .pricing-area .start-label { font-size: 13px; color: #666; font-weight: 600; }
        .price-usd { display: block; font-size: 32px; font-weight: bold; color: var(--navy); }
        .price-php { display: block; font-size: 26px; color: #444; margin-top: -5px; }

        .inclusions-section { padding: 50px 10%; }
        .inclusions-section h3 { margin-bottom: 30px; font-size: 22px; color: var(--navy); }
        .inclusions-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .incl-item { display: flex; align-items: center; gap: 12px; font-size: 15px; color: #444; }
        .incl-icon { width: 24px; color: var(--light-blue); }

        .itinerary-section { padding: 50px 10%; background-color: #f8fafc; }
        .day-card { background: white; border-radius: 4px; overflow: hidden; margin-bottom: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .day-img { width: 100%; height: 350px; object-fit: cover; }
        .day-body { padding: 30px; display: flex; gap: 40px; }
        .day-num { 
            border: 1px solid #ddd; 
            padding: 10px 15px; 
            height: fit-content; 
            text-align: center; 
            border-radius: 4px;
            font-weight: bold;
            color: var(--navy);
            font-size: 18px;
        }
        .day-text h4 { font-size: 22px; color: var(--navy); margin-bottom: 10px; }
        .day-text p { font-size: 14px; color: var(--text-gray); margin-bottom: 20px; }
        
        .things-to-do h5 { font-size: 14px; text-transform: uppercase; margin-bottom: 10px; color: #222; }
        .things-to-do ul { list-style: none; font-size: 13px; color: #555; }
        .things-to-do li { margin-bottom: 8px; position: relative; padding-left: 20px; }
        .things-to-do li::before { content: "•"; position: absolute; left: 0; color: var(--light-blue); font-weight: bold; }

        .selection-footer { 
            position: sticky; bottom: 0; background: white; padding: 20px 10%; 
            display: flex; justify-content: flex-end; border-top: 2px solid var(--btn-blue);
            box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
        }
        .btn-select { 
            background: var(--btn-blue); color: white; border: none; 
            padding: 14px 40px; border-radius: 4px; font-weight: bold; 
            cursor: pointer; text-transform: uppercase; transition: 0.3s;
        }
        .btn-select:hover { background: #008eb0; }

        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; }
        .footer-links { margin-bottom: 20px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; opacity: 0.8; }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo-container">
            <a href="index.php" class="logo-section">
                <div class="logo-text"><h1>SEAVIA</h1><span>Cruise Line PH</span></div>
            </a>
        </div>
        <ul class="nav-menu">
            <li><a href="#" class="nav-link">Cruise with Seavia</a></li>
            <li><a href="ships.php" class="nav-link">Our Ships</a></li>
            <li><a href="plancruise.php" class="nav-link">Destinations</a></li>
            <li><a href="plancruise.php" class="nav-link">Plan a Cruise</a></li>
        </ul>
    </nav>
</header>

<div class="hero-banner">
    <div class="back-nav"><a href="plancruise.php">❮ Back to Find a Cruise</a></div>
</div>

<section class="info-container">
    <div class="title-area">
        <h2><?php echo $cruise_name; ?></h2>
        <p><?php echo $dates; ?> | Ship: <?php echo $ship_name; ?></p>
    </div>
    <div class="pricing-area">
        <span class="start-label">Starting from</span>
        <span class="price-usd">$<?php echo number_format($price_usd); ?> <small>USD</small></span>
        <span class="price-php">₱<?php echo number_format($price_php); ?> <small>PHP</small></span>
    </div>
</section>

<section class="inclusions-section">
    <h3>What's Included in the Price of a Seavia Cruise</h3>
    <div class="inclusions-grid">
        <div class="incl-item">🎭 Broadway-Quality Shows</div>
        <div class="incl-item">🏊 Pools, Waterslides & Recreation</div>
        <div class="incl-item">🛌 Spacious Staterooms</div>
        <div class="incl-item">🍴 Upscale, Casual & 24-Hour Dining</div>
        <div class="incl-item">🔞 Adult-Exclusive Activities</div>
        <div class="incl-item">🧸 Clubs for Kids, Tweens, and Teens</div>
    </div>
</section>

<section class="itinerary-section">
    <h3>Cruise Itinerary</h3>

    <div class="day-card">
        <img src="https://images.unsplash.com/photo-1559511260-66a654ae982a?auto=format&fit=crop&q=80&w=1200" class="day-img">
        <div class="day-body">
            <div class="day-num">Day<br>1</div>
            <div class="day-text">
                <h4>Vancouver (British Columbia), Canada</h4>
                <p>Aboard: 4:00 PM</p>
                <div class="things-to-do">
                    <h5>Some Things to See & Do</h5>
                    <ul>
                        <li>Cross the picturesque Capilano Suspension Bridge</li>
                        <li>Shop along Water Street in the historic Gastown neighborhood</li>
                        <li>Catch a play or music show at the Orpheum Theatre</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="day-card">
        <img src="https://images.unsplash.com/photo-1548574505-5e239809ee19?auto=format&fit=crop&q=80&w=1200" class="day-img">
        <div class="day-body">
            <div class="day-num">Day<br>2</div>
            <div class="day-text">
                <h4>Day at Sea</h4>
                <p>Aboard the <?php echo $ship_name; ?></p>
                <div class="things-to-do">
                    <h5>Some Things to See & Do</h5>
                    <ul>
                        <li>Watch a Broadway-quality musical and splash at one of the sparkling pools</li>
                        <li>Savor upscale restaurants, buffets, poolside snacks and room service</li>
                        <li>Find one-of-a-kind fun in unique venues designed for kids, teens and adults</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<form action="confirm_booking.php" method="POST" class="selection-footer">
    <input type="hidden" name="cruise_id" value="ALASKA-2026-06">
    <button type="submit" class="btn-select">View Staterooms</button>
</form>

<footer>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="#">Privacy Policy</a>
        <a href="contact.php">Contact</a>
    </div>
    <p>© 2026 Seavia Cruise Line PH. All rights reserved.</p>
</footer>

</body>
</html>