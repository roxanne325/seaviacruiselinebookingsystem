<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// 1. Available Cruises Count
$db_result = mysqli_query($conn, "SELECT * FROM destinations");
$total_cruises = mysqli_num_rows($db_result); 

/* --- REAL DATA FROM DB --- */

// 1. Total Revenue (Only Paid bookings)
$rev_query = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM bookings WHERE payment_status = 'Paid'");
$rev_data = mysqli_fetch_assoc($rev_query);
$total_revenue = "₱" . number_format($rev_data['total'] ?? 0, 2);

// 2. Pending Payments (Bookings waiting for verification)
$pending_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE payment_status = 'Pending'");
$pending_data = mysqli_fetch_assoc($pending_query);
$pending_payments = $pending_data['count'];

// 3. Active Holds (Bookings made within the last 24 hours)
$holds_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings WHERE booking_date >= NOW() - INTERVAL 1 DAY");
$holds_data = mysqli_fetch_assoc($holds_query);
$active_holds = $holds_data['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Seavia</title>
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

        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; min-width: 0; }

        .top-header { background: var(--navy); padding: 15px 40px; display: flex; justify-content: center; align-items: center; position: sticky; top: 0; z-index: 99; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .search-container { position: relative; width: 100%; max-width: 600px; }
        .search-container input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 25px; border: none; outline: none; background: rgba(255, 255, 255, 0.15); color: white; font-size: 14px; }
        .search-icon { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: white; }

        .container { padding: 40px; max-width: 1200px; margin: 0 auto; width: 100%; }
        
        .hero { 
            padding: 60px 40px; 
            background: linear-gradient(rgba(13, 40, 71, 0.85), rgba(13, 40, 71, 0.85)), url('picture13.jpg') no-repeat center/cover; 
            color: white; 
            border-radius: 15px; 
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .hero h2 { font-size: 28px; letter-spacing: 1px; }
        .hero h2 span { color: var(--disney-gold); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { 
            background: var(--navy); 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }
        .stat-card:hover { 
            background: var(--light-blue);
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(30, 86, 160, 0.3);
        }
        .stat-card p { font-size: 11px; font-weight: 800; opacity: 0.8; text-transform: uppercase; margin-bottom: 10px; color: var(--disney-gold); }
        .stat-card h3 { font-size: 26px; font-weight: 700; letter-spacing: 1px; }

        .admin-section { margin-top: 20px; }
        .admin-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; }
        .admin-card { 
            background: white; 
            border-radius: 15px; 
            padding: 40px 25px; 
            text-align: center; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            border: 1px solid #eef0f2;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .admin-card:hover { transform: translateY(-5px); }
        .admin-card h4 { color: var(--navy); margin-bottom: 15px; font-size: 15px; font-weight: 800; text-transform: uppercase; }
        .admin-card p { font-size: 13px; color: #666; line-height: 1.6; margin-bottom: 20px; }

        .btn-action { 
            background: var(--navy); 
            color: white; 
            padding: 12px 25px; 
            border-radius: 30px; 
            text-decoration: none; 
            font-size: 11px; 
            font-weight: bold; 
            display: inline-block; 
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-action:hover { background: var(--light-blue); box-shadow: 0 5px 15px rgba(30, 86, 160, 0.3); }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }

        @media (max-width: 1024px) { .stats-grid, .admin-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { .sidebar { width: 70px; } .logo-text, .admin-profile, .nav-links span { display: none; } .main-content { margin-left: 70px; } .admin-grid { grid-template-columns: 1fr; } }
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
            <li><a href="admindashboard.php" class="active">📊 <span>Fleet Overview</span></a></li>
            <li><a href="manage_cruises.php">🚢 <span>Cruise Inventory</span></a></li>
            <li><a href="manage_itinerary.php">🗓️ <span>Itinerary Logistics</span></a></li>
            <li><a href="manage_pricing.php">💰 <span>Tariff & Scheduling</span></a></li>
            <li><a href="manageships.php">🛳️ <span>Ship Management</span></a></li>
            <li><a href="managerooms.php">🛌 <span>Stateroom Management</span></a></li>
            <li><a href="manage_entertainment.php">🎭 <span>Entertainment Hub</span></a></li>
            <li><a href="managedining.php">🍴 <span>Dining Services</span></a></li>
            <li><a href="managepools.php">🏊 <span>Pool Facilities</span></a></li>
            <li><a href="manageusers.php">👤 <span>User Accounts</span></a></li>
            <li><a href="view_bookings.php">📅 <span>Live Reservations</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Global system search...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <section class="hero">
                <h2>WELCOME BACK, <span>ADMIN</span></h2>
                <p style="opacity: 0.8; font-size: 14px; margin-top: 10px;">
                    System Status: <span style="color: #2ecc71;">● Secure & Synchronized</span> | <?php echo date("l, d F Y"); ?>
                </p>
            </section>

            <div class="stats-grid">
                <div class="stat-card">
                    <p>Available Cruises</p>
                    <h3><?php echo $total_cruises; ?></h3>
                </div>
                <div class="stat-card">
                    <p>Active Holds</p>
                    <h3><?php echo $active_holds; ?></h3>
                </div>
                <div class="stat-card">
                    <p>Pending Payments</p>
                    <h3><?php echo $pending_payments; ?></h3>
                </div>
                <div class="stat-card">
                    <p>Total Revenue</p>
                    <h3 style="color: #2ecc71;"><?php echo $total_revenue; ?></h3>
                </div>
            </div>

            <section class="admin-section">
                <div class="admin-grid">
                    
                    <div class="admin-card">
                        <h4>Cruise Inventory</h4>
                        <p>Manage the master list of all available voyages and active ship deployments.</p>
                        <a href="manage_cruises.php" class="btn-action">Manage Cruises</a>
                    </div>

                    <div class="admin-card">
                        <h4>Itinerary Logistics</h4>
                        <p>Configure voyage timelines, stopover durations, and daily route planning.</p>
                        <a href="manage_itinerary.php" class="btn-action">Manage Itinerary</a>
                    </div>

                    <div class="admin-card">
                        <h4>Tariff & Scheduling</h4>
                        <p>Set seasonal pricing, cabin rates, and ticket fare adjustments.</p>
                        <a href="manage_pricing.php" class="btn-action">Manage Pricing</a>
                    </div>

                    <div class="admin-card">
                        <h4>Ship Management</h4>
                        <p>Register new vessels to the fleet and update technical ship specifications.</p>
                        <a href="manageships.php" class="btn-action">Manage Ships</a>
                    </div>

                    <div class="admin-card">
                        <h4>Stateroom Management</h4>
                        <p>Monitor cabin availability, maintenance status, and suite configurations.</p>
                        <a href="managerooms.php" class="btn-action">Manage Rooms</a>
                    </div>

                    <div class="admin-card">
                        <h4>Entertainment Hub</h4>
                        <p>Coordinate theater shows, events, and deck activities for passengers.</p>
                        <a href="manage_entertainment.php" class="btn-action">Manage Events</a>
                    </div>

                    <div class="admin-card">
                        <h4>Dining Services</h4>
                        <p>Manage restaurant menus, dining hall capacities, and meal packages.</p>
                        <a href="managedining.php" class="btn-action">Manage Dining</a>
                    </div>

                    <div class="admin-card">
                        <h4>Pool Facilities</h4>
                        <p>Monitor pool deck maintenance schedules and amenity availability.</p>
                        <a href="managepools.php" class="btn-action">Manage Pools</a>
                    </div>

                    <div class="admin-card">
                        <h4>User Accounts</h4>
                        <p>Manage administrative permissions and monitor system operator activity.</p>
                        <a href="manageusers.php" class="btn-action">Manage Users</a>
                    </div>

                    <div class="admin-card">
                        <h4>Live Reservations</h4>
                        <p>Track guest bookings and verify real-time PayMongo transactions.</p>
                        <a href="view_bookings.php" class="btn-action">Verify Records</a>
                    </div>

                </div>
            </section>
        </div>

        <footer>
            <p>&copy; 2026 Seavia Cruise Booking System | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: High Security</p>
        </footer>
    </main>
</body>
</html>