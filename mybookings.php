<?php 
session_start(); 

// Initialize the bookings array if it doesn't exist
if (!isset($_SESSION['all_bookings'])) {
    $_SESSION['all_bookings'] = [];
}

// Check if we just arrived from a successful booking (confirm.php)
if (isset($_SESSION['booking_data'])) {
    $new_id = $_SESSION['booking_data']['id'];
    
    // Check if this specific ID is already in our list to avoid duplicates on refresh
    $exists = false;
    foreach ($_SESSION['all_bookings'] as $b) {
        if ($b['id'] === $new_id) { $exists = true; break; }
    }
    
    if (!$exists) {
        $_SESSION['all_bookings'][] = $_SESSION['booking_data'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Seavia</title>
    <style>
        :root {
            --navy: #0d2847;
            --light-blue: #1e56a0;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { background-color: var(--white); min-height: 100vh; display: flex; flex-direction: column; }

        .top-bar {
            background-color: var(--navy);
            padding: 10px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        .logo-section { display: flex; align-items: center; gap: 12px; }
        .logo-section img { width: 70px; height: 55px; } /* Matches Dashboard Height */
        .logo-text h1 { font-size: 20px; letter-spacing: 2px; line-height: 1; }
        .logo-text span { font-size: 11px; opacity: 0.8; }

        .search-container { flex: 1; max-width: 500px; margin: 0 40px; position: relative; }
        .search-container input {
            width: 100%; padding: 8px 40px 8px 20px;
            border-radius: 20px; border: none; outline: none; font-size: 14px;
        }
        .search-icon { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #666; }

        .btn-logout {
            background: var(--light-blue);
            color: white; padding: 6px 30px;
            border-radius: 20px; text-decoration: none;
            font-size: 13px; font-weight: bold; text-transform: uppercase;
        }

        .nav-bar {
            background: white; display: flex; justify-content: center;
            gap: 40px; padding: 15px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .nav-bar a {
            text-decoration: none; color: var(--navy);
            font-weight: bold; font-size: 12px; text-transform: uppercase; padding: 8px 25px;
        }
        .nav-bar a.active { background-color: var(--light-blue); color: white; border-radius: 20px; }

        .booking-wrapper { padding: 40px 8%; flex: 1; background-color: #f4f7f9; } /* Light gray area for cards only */
        
        .booking-container {
            background: #444; width: 100%; max-width: 1000px; margin: 0 auto 30px auto;
            border-radius: 40px; display: flex; overflow: hidden; padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .card-side { flex: 1; display: flex; align-items: center; justify-content: center; padding-right: 15px; border-right: 2px solid white; }
        .image-side { flex: 1; padding-left: 15px; }

        .booking-card {
            background: var(--navy); color: white; padding: 30px; border-radius: 15px; width: 100%; text-align: center;
        }
        .booking-card h2 { margin-bottom: 20px; font-size: 20px; }
        .booking-card p { margin-bottom: 8px; font-size: 15px; }
        
        .booking-btn {
            display: block; width: 100%; padding: 12px; border-radius: 20px; margin-top: 15px;
            text-decoration: none; font-weight: bold; background: var(--light-blue); color: white;
            font-size: 13px; text-transform: uppercase;
        }

        .booking-img { width: 100%; height: 100%; object-fit: cover; border-radius: 20px; }

        .no-bookings { text-align: center; padding: 100px; color: var(--navy); }

        footer {
            background: var(--navy); 
            color: white; 
            text-align: center;
            padding: 30px; 
            font-size: 12px; 
            border-top: 1px solid rgba(255,255,255,0.1); /* Matches Dashboard border */
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="logo-section">
        <img src="logo.png" alt="Seavia Logo">
        <div class="logo-text">
            <h1>SEAVIA</h1>
            <span>Cruise Line PH</span>
        </div>
    </div>
    <div class="search-container">
        <input type="text" placeholder="Search cruise, destination...">
        <span class="search-icon">🔍</span>
    </div>
    <a href="logout.php" class="btn-logout">LOGOUT</a>
</div>

<nav class="nav-bar">
    <a href="userdashboard.php">HOME</a>
    <a href="bookcruise.php">BOOK CRUISE</a>
    <a href="about.php">ABOUT US</a>
    <a href="contact.php">CONTACT US</a>
    <a href="mybookings.php" class="active">MY BOOKINGS</a>
</nav>

<div class="booking-wrapper">
    <?php if (empty($_SESSION['all_bookings'])): ?>
        <div class="no-bookings">
            <h2>No bookings found.</h2>
            <p>Start your journey by booking a cruise today!</p>
            <br>
            <a href="bookcruise.php" class="btn-logout">Book Now</a>
        </div>
    <?php else: ?>
        <?php foreach (array_reverse($_SESSION['all_bookings']) as $booking): ?>
            <div class="booking-container">
                <div class="card-side">
                    <div class="booking-card">
                        <h2>BOOKING DETAILS</h2>
                        <p><b>ID: <?php echo $booking['id']; ?></b></p>
                        <p>Cruise: <?php echo $booking['cruise']; ?></p>
                        <p>Date: <?php echo $booking['date']; ?></p>
                        <p>Passengers: <?php echo $booking['passengers']; ?></p>
                        <p>Status: <span style="color: #4CAF50;">Confirmed</span></p>
                        <a href="ticket.php" class="booking-btn">VIEW TICKET</a>
                        <a href="#" class="booking-btn" style="background: #a01e1e;">CANCEL BOOKING</a>
                    </div>
                </div>
                <div class="image-side">
                    <img src="picture12.png" class="booking-img" alt="Digital Booking Experience">
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<footer>
    <p>TERMS & CONDITIONS &nbsp;&nbsp;&nbsp;&nbsp; PRIVACY POLICY</p>
    <p style="margin-top: 10px; opacity: 0.7;">@2026 Seavia Cruise Booking System. All rights reserved.</p>
</footer>

</body>
</html>