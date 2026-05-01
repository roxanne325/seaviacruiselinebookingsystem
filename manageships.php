<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM ships WHERE id=$id");
    header("Location: manageships.php");
}

// Handle Add/Edit
if (isset($_POST['save_ship'])) {
    $name = mysqli_real_escape_string($conn, $_POST['ship_name']);
    $class = mysqli_real_escape_string($conn, $_POST['ship_class']);
    $cap = $_POST['capacity'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    if (!empty($_POST['ship_id'])) {
        $id = $_POST['ship_id'];
        mysqli_query($conn, "UPDATE ships SET ship_name='$name', ship_class='$class', capacity='$cap', description='$desc' WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO ships (ship_name, ship_class, capacity, current_passengers, description) VALUES ('$name', '$class', '$cap', 0, '$desc')");
    }
    header("Location: manageships.php");
}

$ships = mysqli_query($conn, "SELECT * FROM ships");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ship Management | Seavia Admin</title>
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

        .admin-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; margin-bottom: 30px; }
        .admin-card h4 { color: var(--navy); margin-bottom: 20px; font-size: 18px; letter-spacing: 1px; text-transform: uppercase; font-weight: 800; }

        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #eef0f2; border-radius: 8px; background: #f8f9fb; font-size: 14px; outline: none; }
        
        .btn-submit { background: var(--navy); color: white; border: none; padding: 12px 30px; border-radius: 30px; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 11px; text-transform: uppercase; }
        .btn-submit:hover { background: var(--light-blue); }

        .ship-table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        .ship-table th { background: #f8f9fb; padding: 18px; text-align: left; font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        .ship-table td { padding: 18px; border-top: 1px solid #f0f2f5; font-size: 14px; color: #444; }
        
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .status-full { background: #ffebee; color: var(--danger); }
        .status-ok { background: #e8f5e9; color: var(--success); }

        .action-link { text-decoration: none; font-weight: bold; font-size: 11px; margin-right: 15px; padding: 5px 10px; border-radius: 4px; transition: 0.3s; }
        .edit-link { color: var(--light-blue); border: 1px solid var(--light-blue); }
        .delete-link { color: var(--danger); border: 1px solid var(--danger); }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }

        @media (max-width: 768px) { .sidebar { width: 70px; } .logo-text, .admin-profile, .nav-links span { display: none; } .main-content { margin-left: 70px; } .form-grid { grid-template-columns: 1fr; } }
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
            <li><a href="manageships.php" class="active">🛳️ <span>Ship Management</span></a></li>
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
                <input type="text" placeholder="Search vessels in fleet...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="admin-card">
                <h4>Vessel Registration</h4>
                <form method="POST">
                    <input type="hidden" name="ship_id" id="ship_id">
                    <div class="form-grid">
                        <input type="text" name="ship_name" id="ship_name" placeholder="Vessel Name" required>
                        <input type="text" name="ship_class" id="ship_class" placeholder="Vessel Class" required>
                        <input type="number" name="capacity" id="capacity" placeholder="Max Capacity" required>
                    </div>
                    <textarea name="description" id="description" rows="3" placeholder="Vessel Description / Technical Specs" style="margin-bottom: 20px;"></textarea>
                    <button type="submit" name="save_ship" class="btn-submit">Save Vessel Details</button>
                </form>
            </div>

            <table class="ship-table">
                <thead>
                    <tr>
                        <th>Vessel Name</th>
                        <th>Class</th>
                        <th>Total Passengers</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($ships)): 
                        $pax = $row['current_passengers'] ?? 0;
                        $cap = $row['capacity'];
                        $is_full = ($pax >= $cap);
                    ?>
                    <tr>
                        <td><strong><?php echo $row['ship_name']; ?></strong></td>
                        <td><?php echo $row['ship_class']; ?></td>
                        <td style="font-weight: bold;">
                            <?php echo number_format($pax); ?> / <?php echo number_format($cap); ?>
                        </td>
                        <td>
                            <?php if($is_full): ?>
                                <span class="status-badge status-full">FULL / UNAVAILABLE</span>
                            <?php else: ?>
                                <span class="status-badge status-ok">AVAILABLE</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="#" class="action-link edit-link" onclick="fillForm(<?php echo htmlspecialchars(json_encode($row)); ?>)">EDIT</a>
                            <a href="manageships.php?delete=<?php echo $row['id']; ?>" class="action-link delete-link" onclick="return confirm('Remove vessel from fleet?')">DELETE</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <footer>
            <p>&copy; 2026 Seavia Cruise Booking System | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: High Security</p>
        </footer>
    </main>

    <script>
        function fillForm(data) {
            document.getElementById('ship_id').value = data.id;
            document.getElementById('ship_name').value = data.ship_name;
            document.getElementById('ship_class').value = data.ship_class;
            document.getElementById('capacity').value = data.capacity;
            document.getElementById('description').value = data.description;
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
    </script>
</body>
</html>