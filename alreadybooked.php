<?php
session_start();

// 1. Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

/** * 2. USER-SIDE FILTERING LOGIC
 * We prioritize 'customer_email' from the booking session or 'email' from the login session.
 * This ensures the user only sees THEIR own bookings.
 */
$user_email = $_SESSION['customer_email'] ?? ($_SESSION['email'] ?? ''); 

// 3. The Query: Strictly filter by the logged-in user's email
$query = "SELECT * FROM bookings WHERE customer_email = '$user_email' ORDER BY booking_date DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Already Booked | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-dark: rgba(9, 29, 54, 0.85);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --success: #27ae60;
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

        .section-container { padding: 60px 10%; text-align: left; min-height: 60vh; }
        .section-container h3 { font-size: 32px; color: var(--navy); margin-bottom: 40px; text-transform: uppercase; letter-spacing: 1px; text-align: center; }

        .booking-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #eee;
            transition: 0.3s;
        }
        .booking-card:hover { transform: translateY(-5px); }

        .booking-info h4 { color: var(--navy); font-size: 20px; margin-bottom: 10px; text-transform: uppercase; }
        .booking-info p { color: #666; font-size: 14px; margin: 4px 0; line-height: 1.6; }
        .status-badge {
            background: var(--success);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 10px;
        }

        .price-tag { font-size: 24px; font-weight: 900; color: var(--navy); text-align: right; }
        
        .ticket-action { text-align: right; }
        .view-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 25px;
            background: var(--btn-blue);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .view-btn:hover { background: var(--navy); transform: scale(1.05); }

        .no-bookings { text-align: center; padding: 80px 20px; background: white; border-radius: 15px; box-shadow: 0 10px 35px rgba(0,0,0,0.05); }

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

<div class="section-container">
    <h3>My Bookings</h3>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="booking-card">
                <div class="booking-info">
                    <span class="status-badge"><?php echo htmlspecialchars($row['payment_status']); ?></span>
                    <h4>Reference: <?php echo htmlspecialchars($row['paymongo_checkout_id']); ?></h4>
                    <p><strong>Passenger Name:</strong> <?php echo htmlspecialchars($row['customer_name']); ?></p>
                    <p><strong>Booking Date:</strong> <?php echo date('F j, Y | g:i A', strtotime($row['booking_date'])); ?></p>
                </div>

                <div class="ticket-action">
                    <div class="price-tag">₱<?php echo number_format($row['total_amount'], 2); ?></div>
                    <?php 
                        $temp_ticket_id = "SEAVIA-" . $row['id']; 
                    ?>
                    <a href="boardingpass.php?id=<?php echo $row['id']; ?>" class="view-btn">View Boarding Pass</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-bookings">
            <h4 style="color: var(--navy); margin-bottom: 10px;">No Active Bookings Found</h4>
            <p style="color: #666; margin-bottom: 25px;">You haven't reserved any luxury cruises yet. Ready to start your adventure?</p>
            <a href="plancruise.php" class="hero-btn" style="padding: 12px 30px; text-decoration:none;">Start Planning</a>
        </div>
    <?php endif; ?>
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