<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Handle Refund Action
if (isset($_GET['action']) && $_GET['action'] == 'refund') {
    $id = $_GET['id'];
    mysqli_query($conn, "UPDATE bookings SET payment_status = 'Refunded' WHERE id = '$id'");
    header("Location: view_bookings.php?msg=Refund Processed");
}

$query = "SELECT * FROM bookings ORDER BY booking_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Reservations | Seavia Admin</title>
    <style>
        :root {
            --navy: #0d2847;
            --light-blue: #1e56a0;
            --white: #ffffff;
            --sidebar-dark: #1a1a1a; 
            --disney-gold: #c5a059;
            --soft-gray: #f8f9fb;
            --success: #27ae60;
            --danger: #eb3b5a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f0f2f5; min-height: 100vh; overflow-x: hidden; }

        /* --- SIDEBAR --- */
        .sidebar { width: 260px; background-color: var(--sidebar-dark); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100; overflow-y: auto; }
        
        .logo-section { padding: 25px 15px; background-color: #000; display: flex; align-items: center; gap: 12px; }
        .logo-section img { width: 55px; height: auto; } 
        .logo-text h1 { font-size: 20px; letter-spacing: 1px; color: white; line-height: 1; font-weight: 900; text-transform: uppercase; }
        .logo-text span { font-size: 11px; opacity: 0.9; color: #bdc3c7; display: block; text-transform: uppercase; font-weight: 700; margin-top: 3px; letter-spacing: 0.5px; }

        .admin-profile { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .admin-profile .avatar { width: 70px; height: 70px; background: #333; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 25px; border: 2px solid var(--light-blue); }
        
        .nav-links { list-style: none; margin-top: 10px; padding-bottom: 20px; }
        .nav-links li a { display: block; padding: 12px 25px; color: #ccc; text-decoration: none; font-size: 13px; font-weight: 500; transition: 0.3s; }
        .nav-links li a:hover, .nav-links li a.active { color: white; background: var(--light-blue); }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; min-width: 0; }

        .top-header { background: var(--navy); padding: 15px 40px; display: flex; justify-content: center; align-items: center; position: sticky; top: 0; z-index: 99; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .search-container { position: relative; width: 100%; max-width: 600px; }
        .search-container input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 25px; border: none; outline: none; background: rgba(255, 255, 255, 0.15); color: white; font-size: 14px; }
        .search-icon { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: white; }

        .container { padding: 40px; max-width: 1200px; margin: 0 auto; width: 100%; }
        
        /* --- TABLE STYLING --- */
        .table-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .table-card h2 { color: var(--navy); margin-bottom: 5px; font-size: 22px; }
        .table-card p { font-size: 13px; color: #666; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; }
        th { background: var(--navy); color: white; padding: 15px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #444; }
        
        /* Status Badges */
        .status-paid { color: var(--success); font-weight: bold; background: rgba(39, 174, 96, 0.1); padding: 4px 10px; border-radius: 20px; font-size: 11px; }
        .status-pending { color: #f39c12; font-weight: bold; background: rgba(243, 156, 18, 0.1); padding: 4px 10px; border-radius: 20px; font-size: 11px; }
        .status-refunded { color: var(--danger); font-weight: bold; background: rgba(235, 59, 90, 0.1); padding: 4px 10px; border-radius: 20px; font-size: 11px; }

        .btn-refund { background: var(--danger); color: white; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-size: 11px; font-weight: bold; transition: 0.3s; text-transform: uppercase; }
        .btn-refund:hover { background: #c0392b; }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }

        code { background: #f4f4f4; padding: 2px 5px; border-radius: 4px; font-family: monospace; color: #e83e8c; }

        @media (max-width: 768px) { .sidebar { width: 70px; } .logo-text, .admin-profile, .nav-links span { display: none; } .main-content { margin-left: 70px; } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-section">
            <img src="logo.png" alt="Seavia Logo">
            <div class="logo-text">
                <h1>SEAVIA</h1>
                <span>CRUISE LINE PH | ADMIN PANEL</span>
            </div>
        </div>
        <div class="admin-profile">
            <div class="avatar">👤</div>
            <p style="font-size: 14px; font-weight: bold;">ROXANNE MAE GABAYAN</p>
            <p style="font-size: 11px; color: var(--light-blue);">Online</p>
        </div>
        <ul class="nav-links">
            <li><a href="admindashboard.php">📊 <span>Fleet Overview</span></a></li>
            <li><a href="manage_cruises.php">🚢 <span>Cruise Inventory</span></a></li>
            <li><a href="manage_itinerary.php">🗓️ <span>Itinerary Logistics</span></a></li>
            <li><a href="manage_pricing.php">💰 <span>Tariff & Scheduling</span></a></li>
            <li><a href="manageships.php">🛳️ <span>Ship Management</span></a></li>
            <li><a href="managerooms.php">🛌 <span>Stateroom Management</span></a></li>
            <li><a href="manage_entertainment.php">🎭 <span>Entertainment Hub</span></a></li>
            <li><a href="managedining.php">🍴 <span>Dining Services</span></a></li>
            <li><a href="managepools.php">🏊 <span>Pool Facilities</span></a></li>
            <li><a href="manageusers.php">👤 <span>User Accounts</span></a></li>
            <li><a href="view_bookings.php" class="active">📅 <span>Live Reservations</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Search reservations by name or email...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="table-card">
                <h2>Live Cruise Reservations</h2>
                <p>System found <strong><?php echo mysqli_num_rows($result); ?></strong> total bookings in the database.</p>

                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Customer Name</th>
                            <th>PayMongo ID</th>
                            <th>Amount (PHP)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></strong></td>
                            <td>
                                <?php echo $row['customer_name']; ?><br>
                                <small style="color: #888;"><?php echo $row['customer_email']; ?></small>
                            </td>
                            <td><code><?php echo $row['paymongo_checkout_id']; ?></code></td>
                            <td>₱<?php echo number_format($row['total_amount'], 2); ?></td>
                            <td>
                                <span class="status-<?php echo strtolower($row['payment_status']); ?>">
                                    <?php echo $row['payment_status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['payment_status'] == 'Paid'): ?>
                                    <a href="view_bookings.php?action=refund&id=<?php echo $row['id']; ?>" 
                                       class="btn-refund" onclick="return confirm('Refund this payment due to weather/cancellation?')">
                                       Issue Refund
                                    </a>
                                <?php else: ?>
                                    <span style="color: #ccc; font-size: 11px;">NO ACTION</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <br>
                <a href="admindashboard.php" style="text-decoration: none; color: var(--light-blue); font-size: 13px; font-weight: bold;">← Return to Fleet Overview</a>
            </div>
        </div>

        <footer>
            <p>&copy; 2026 Seavia Cruise Booking System | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: High Security</p>
        </footer>
    </main>
</body>
</html>