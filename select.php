<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// 1. Get Room Details based on ID passed from previous page
$room_id = $_GET['id'] ?? 0;
$query = "SELECT * FROM staterooms WHERE id = " . (int)$room_id;
$result = mysqli_query($conn, $query);
$room_data = mysqli_fetch_assoc($result);

// Default values if no room found
if (!$room_data) {
    die("Stateroom not found. Please go back.");
}

// 2. Retrieve party data from Session
$display_adults = $_SESSION['total_adults'] ?? 2;
$display_children = $_SESSION['total_children'] ?? 1;
$display_rooms = $_SESSION['total_rooms'] ?? 1;

// 3. Pricing Logic
$exchange_rate = 59.88; 
$room_price_php = $room_data['price'];
$room_price_usd = $room_price_php / $exchange_rate;

$base_price_adult = $room_price_usd * 0.4; 
$base_price_child = $room_price_usd * 0.25; 
$taxes_and_fees = ($room_price_usd * 0.1) * $display_rooms; 

$total_usd = ($base_price_adult * $display_adults) + ($base_price_child * $display_children) + $taxes_and_fees;
$total_php = $total_usd * $exchange_rate;

// --- UPDATED SESSION LOGIC (Ensures data carries over to selectstateroom.php) ---
$_SESSION['selected_room_id'] = $room_id;
$_SESSION['selected_room_name'] = $room_data['name'];
$_SESSION['selected_room_category'] = $room_data['category'];
$_SESSION['selected_room_image'] = $room_data['image'];
$_SESSION['total_usd'] = $total_usd;
$_SESSION['final_price_php'] = $total_php;

// Set default ship/date if not already set elsewhere
if(!isset($_SESSION['selected_ship'])) { $_SESSION['selected_ship'] = "Seavia Adventure"; }
if(!isset($_SESSION['selected_date'])) { $_SESSION['selected_date'] = "Jan 31, 2027"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Your Selection | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --accent-teal: #00a4bd;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f9; color: #333; overflow-x: hidden; }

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

        .dropdown-content { position: absolute; top: 80px; left: 50%; transform: translateX(-50%) translateY(10px); background-color: var(--dropdown-bg); min-width: 240px; box-shadow: 0 15px 30px rgba(0,0,0,0.2); border-radius: 0 0 8px 8px; padding: 20px; opacity: 0; visibility: hidden; transition: all 0.3s ease; display: flex; flex-direction: column; gap: 8px; }
        .nav-item:hover .dropdown-content { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .dropdown-group h4 { font-size: 11px; text-transform: uppercase; color: #777; margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 4px; }
        .dropdown-content a { color: var(--navy); text-decoration: none; font-size: 13px; padding: 6px 0; display: block; transition: 0.2s; }
        .dropdown-content a:hover { color: var(--light-blue); padding-left: 8px; background: #f8f9fa; }

        .auth-container { flex: 1; display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
        .auth-btn { background-color: var(--btn-blue); color: var(--white) !important; padding: 8px 18px !important; border-radius: 20px; font-size: 11px !important; font-weight: 700 !important; text-decoration: none; text-transform: uppercase; transition: 0.3s; }
        .auth-btn:hover { background-color: #1a4685; }
        .cart-link { color: var(--white); text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; display: flex; align-items: center; gap: 5px; }

        /* --- SELECTION CONTENT --- */
        .booking-header { background: #fff; padding: 20px 10%; border-bottom: 1px solid #e0e0e0; display: flex; align-items: center; justify-content: space-between; }
        .back-link { color: var(--light-blue); text-decoration: none; font-size: 13px; font-weight: 700; text-transform: uppercase; }

        .selection-grid { display: grid; grid-template-columns: 320px 1fr; gap: 40px; padding: 40px 10%; max-width: 1400px; margin: 0 auto; min-height: 600px; }
        
        .sidebar-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .sidebar-card h4 { color: var(--navy); margin-bottom: 15px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
        .party-stat { margin-bottom: 10px; font-size: 14px; display: flex; justify-content: space-between; }

        .main-card { background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        .room-hero { height: 350px; background-size: cover; background-position: center; position: relative; }
        .room-tag { position: absolute; bottom: 20px; left: 20px; background: var(--accent-teal); color: white; padding: 8px 15px; border-radius: 5px; font-weight: 700; font-size: 12px; text-transform: uppercase; }
        
        .room-details { padding: 40px; }
        .room-details h2 { font-size: 28px; color: var(--navy); margin-bottom: 10px; }
        .specs { color: #666; font-size: 14px; margin-bottom: 30px; display: flex; gap: 20px; }

        .price-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .price-table td { padding: 12px 0; border-bottom: 1px solid #eee; font-size: 15px; }
        .price-label { color: #777; }
        .price-value { text-align: right; font-weight: 600; }

        .total-box { background: #f8f9fa; padding: 25px; border-radius: 10px; text-align: right; }
        .total-box .usd { font-size: 24px; font-weight: 800; color: var(--navy); }
        .total-box .php { font-size: 18px; color: var(--light-blue); font-weight: 700; margin-top: 5px; }

        .find-btn { 
            background-color: var(--btn-blue); 
            color: var(--white); 
            text-decoration: none; 
            padding: 15px 40px; 
            border-radius: 30px; 
            font-size: 14px; 
            font-weight: 700; 
            text-transform: uppercase; 
            transition: 0.3s;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            display: inline-block;
        }
        .find-btn:hover { background-color: #1a4685; transform: scale(1.02); }

        /* --- FOOTER --- */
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

<div class="booking-header">
    <a href="confirmtravelparty.php" class="back-link">❮ Change Room Type</a>
    <span style="font-size: 12px; font-weight: 700; color: #999;">
</div>

<div class="selection-grid">
    <aside>
        <div class="sidebar-card">
            <h4>Travel Party</h4>
            <div class="party-stat"><span>Adults</span> <span><?php echo $display_adults; ?></span></div>
            <div class="party-stat"><span>Children</span> <span><?php echo $display_children; ?></span></div>
            <div class="party-stat"><span>Rooms</span> <span><?php echo $display_rooms; ?></span></div>
            
            <h4 style="margin-top: 30px;">Category</h4>
            <p style="font-size: 14px; color: var(--light-blue); font-weight: 700;">
                <?php echo htmlspecialchars($room_data['category']); ?>
            </p>
        </div>
    </aside>

    <main class="main-card">
        <div class="room-hero" style="background-image: url('<?php echo $room_data['image']; ?>');">
            <div class="room-tag">Guaranteed Selection</div>
        </div>

        <div class="room-details">
            <h2><?php echo htmlspecialchars($room_data['name']); ?></h2>
            <div class="specs">
                <span>📏 <?php echo $room_data['size']; ?> sq ft</span>
                <span>👥 Sleeps <?php echo $room_data['sleeps']; ?></span>
            </div>

            <table class="price-table">
                <tr>
                    <td class="price-label">Room Subtotal (x<?php echo $display_rooms; ?>)</td>
                    <td class="price-value">$<?php echo number_format($room_price_usd * $display_rooms, 2); ?></td>
                </tr>
                <tr>
                    <td class="price-label">Passenger Base Fares</td>
                    <td class="price-value">$<?php echo number_format(($base_price_adult * $display_adults) + ($base_price_child * $display_children), 2); ?></td>
                </tr>
                <tr>
                    <td class="price-label">Taxes & Port Fees</td>
                    <td class="price-value">$<?php echo number_format($taxes_and_fees, 2); ?></td>
                </tr>
            </table>

            <div class="total-box">
                <div class="usd">Total: $<?php echo number_format($total_usd, 2); ?> USD</div>
                <div class="php">₱<?php echo number_format($total_php, 2); ?> PHP</div>
                
                <form action="paymentpaymongo.php" method="POST">
                    <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                    <button type="submit" class="find-btn">Proceed to Checkout</button>
                </form>
            </div>
        </div>
    </main>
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