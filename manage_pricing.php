<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

// Access Control
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Handle Delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM cruise_schedules WHERE id=$id");
    header("Location: manage_pricing.php");
}

// Handle Add/Edit
if(isset($_POST['save_schedule'])) {
    $id = $_POST['id'];
    $dest = mysqli_real_escape_string($conn, $_POST['destination']);
    $date = $_POST['departure_date'];
    $nights = $_POST['nights'];
    $ship = mysqli_real_escape_string($conn, $_POST['ship_name']);
    $price = $_POST['price'];

    if($id == "") {
        mysqli_query($conn, "INSERT INTO cruise_schedules (destination, departure_date, nights, ship_name, price) VALUES ('$dest', '$date', '$nights', '$ship', '$price')");
    } else {
        mysqli_query($conn, "UPDATE cruise_schedules SET destination='$dest', departure_date='$date', nights='$nights', ship_name='$ship', price='$price' WHERE id=$id");
    }
    header("Location: manage_pricing.php");
}

$result = mysqli_query($conn, "SELECT * FROM cruise_schedules ORDER BY departure_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pricing & Dates | Seavia Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        .page-header { margin-bottom: 30px; }
        .page-header h2 { color: var(--navy); font-size: 24px; text-transform: uppercase; font-weight: 800; }

        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #eef0f2; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        
        input, select { padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 14px; }
        input:focus { border-color: var(--light-blue); }

        .btn-save { background: var(--navy); color: white; padding: 12px 25px; border: none; border-radius: 30px; cursor: pointer; font-weight: bold; text-transform: uppercase; font-size: 11px; transition: 0.3s; }
        .btn-save:hover { background: var(--light-blue); }

        .table-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--navy); color: white; padding: 15px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px; border-bottom: 1px solid #f0f2f5; font-size: 14px; color: #444; }
        tr:hover { background-color: #f9fbff; }

        .action-btns { display: flex; gap: 10px; }
        .btn-edit { color: #f39c12; background: none; border: none; cursor: pointer; font-weight: 600; font-size: 13px; }
        .btn-delete { color: var(--danger); text-decoration: none; font-weight: 600; font-size: 13px; }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }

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
            <li><a href="manage_pricing.php" class="active">💰 <span>Tariff & Scheduling</span></a></li>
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
            <div class="page-header">
                <h2><i class="fa fa-calendar-alt"></i> Tariff & Scheduling</h2>
                <p style="font-size: 14px; color: #777; margin-top: 5px;">Configure seasonal pricing and voyage departure dates.</p>
            </div>

            <div class="form-card">
                <form method="POST">
                    <input type="hidden" name="id" id="form_id">
                    <div class="form-grid">
                        <input type="text" name="destination" id="form_dest" placeholder="Destination (e.g. Bahamas)" required>
                        <input type="date" name="departure_date" id="form_date" required>
                        <input type="number" name="nights" id="form_nights" placeholder="Number of Nights" required>
                        <input type="text" name="ship_name" id="form_ship" placeholder="Vessel Name" required>
                        <input type="number" name="price" id="form_price" placeholder="Price (USD)" required>
                        <button type="submit" name="save_schedule" class="btn-save">Save Schedule</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Destination</th>
                            <th>Departure Date</th>
                            <th>Nights</th>
                            <th>Vessel</th>
                            <th>Base Fare</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td style="font-weight: 700; color: var(--navy);"><?php echo $row['destination']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['departure_date'])); ?></td>
                            <td><?php echo $row['nights']; ?> Nights</td>
                            <td><?php echo $row['ship_name']; ?></td>
                            <td style="color: var(--success); font-weight: bold;">$<?php echo number_format($row['price'], 0); ?></td>
                            <td>
                                <div class="action-btns">
                                    <button class="btn-edit" onclick="editRow(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Archive this schedule?')">
                                        <i class="fa fa-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            <p>&copy; 2026 Seavia Cruise Booking System | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: High Security</p>
        </footer>
    </main>

    <script>
        function editRow(data) {
            document.getElementById('form_id').value = data.id;
            document.getElementById('form_dest').value = data.destination;
            document.getElementById('form_date').value = data.departure_date;
            document.getElementById('form_nights').value = data.nights;
            document.getElementById('form_ship').value = data.ship_name;
            document.getElementById('form_price').value = data.price;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>