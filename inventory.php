<?php
session_start();

// Set timezone to Manila
date_default_timezone_set('Asia/Manila'); 

// Security Check: Only admins allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* MOCK DATA for Inventory 
   In your real system, you would fetch this using: 
   $result = mysqli_query($conn, "SELECT * FROM cruises");
*/
$inventory = [
    ['id' => 1, 'ship' => 'Seavia Majestic', 'destination' => 'Singapore to Tokyo', 'inside' => 45, 'oceanview' => 12, 'verandah' => 5, 'price' => 45000, 'status' => 'Active'],
    ['id' => 2, 'ship' => 'Seavia Pearl', 'destination' => 'Bahamas Getaway', 'inside' => 10, 'oceanview' => 0, 'verandah' => 2, 'price' => 32000, 'status' => 'Sold Out'],
    ['id' => 3, 'ship' => 'Seavia Horizon', 'destination' => 'Mediterranean Tour', 'inside' => 120, 'oceanview' => 55, 'verandah' => 20, 'price' => 88000, 'status' => 'Active'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #0d2847;
            --light-blue: #1e56a0;
            --white: #ffffff;
            --sidebar-dark: #1a1a1a; 
            --accent-gold: #c5a059;
            --danger: #e74c3c;
            --success: #27ae60;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f4f7f6; min-height: 100vh; overflow-x: hidden; }

        .sidebar { width: 260px; background-color: var(--sidebar-dark); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100; }
        .logo-section { padding: 25px 15px; background-color: #000; display: flex; flex-direction: row; align-items: center; justify-content: flex-start; gap: 12px; }
        .logo-section img { width: 65px; height: auto; } 
        .logo-text h1 { font-size: 18px; letter-spacing: 1px; color: white; line-height: 1.2; }
        .logo-text span { font-size: 10px; opacity: 0.7; color: white; display: block; text-transform: uppercase; }
        .admin-profile { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .admin-profile .avatar { width: 70px; height: 70px; background: #333; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 25px; border: 2px solid var(--light-blue); }
        .nav-links { list-style: none; margin-top: 10px; }
        .nav-links li a { display: block; padding: 15px 25px; color: #ccc; text-decoration: none; font-size: 13px; font-weight: 500; transition: 0.3s; }
        .nav-links li a:hover { color: white; background: var(--light-blue); }
        .nav-links li a.active { color: white; background: var(--light-blue); }

        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; }
        .top-header { background: var(--navy); padding: 15px 40px; display: flex; justify-content: center; align-items: center; position: sticky; top: 0; z-index: 99; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .search-container { position: relative; width: 100%; max-width: 600px; }
        .search-container input { width: 100%; padding: 10px 45px 10px 20px; border-radius: 25px; border: none; outline: none; background: rgba(255, 255, 255, 0.15); color: white; font-size: 14px; }

        .content-body { padding: 30px; }
        .inventory-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .inventory-header h2 { color: var(--navy); }

        .inventory-table-container { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8f9fa; color: var(--navy); padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #444; }

        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .status-active { background: #e3f9e5; color: var(--success); }
        .status-soldout { background: #ffebee; color: var(--danger); }

        .btn-add { background: var(--light-blue); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-size: 13px; font-weight: bold; transition: 0.3s; }
        .btn-add:hover { background: var(--navy); }
        
        .action-link { text-decoration: none; color: var(--light-blue); font-weight: bold; margin-right: 10px; }
        .action-delete { color: var(--danger); }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-section">
            <img src="logo.png" alt="Seavia Logo">
            <div class="logo-text">
                <h1>SEAVIA</h1>
                <span>CRUISE LINE</span>
            </div>
        </div>
        <div class="admin-profile">
            <div class="avatar">👤</div>
            <p style="font-size: 14px; font-weight: bold;">ROXANNE MAE</p>
            <p style="font-size: 11px; color: #4CAF50;">● SYSTEM ADMIN</p>
        </div>
        <ul class="nav-links">
            <li><a href="admindashboard.php">📊 <span>Dashboard Overview</span></a></li>
            <li><a href="inventory.php" class="active">🚢 <span>Manage Inventory</span></a></li>
            <li><a href="view_bookings.php">📅 <span>Live Reservations</span></a></li>
            <li><a href="payments.php">💳 <span>Verify Payments</span></a></li>
            <li><a href="manifest.php">📜 <span>Passenger Manifest</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Search Inventory (Ship Name, Destination)...">
                <span style="position: absolute; right: 20px; top: 10px; color: white;">🔍</span>
            </div>
        </header>

        <div class="content-body">
            <div class="inventory-header">
                <div>
                    <h2>CRUISE INVENTORY</h2>
                    <p style="font-size: 13px; color: #666;">Control room availability and pricing (Disney Admin Step 1)</p>
                </div>
                <a href="add_cruise_form.php" class="btn-add">+ ADD NEW CRUISE</a>
            </div>

            <div class="inventory-table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ship Name</th>
                            <th>Destination</th>
                            <th>Inside</th>
                            <th>Oceanview</th>
                            <th>Verandah</th>
                            <th>Starting Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($inventory as $item): ?>
                        <tr>
                            <td><strong><?php echo $item['ship']; ?></strong></td>
                            <td><?php echo $item['destination']; ?></td>
                            <td><?php echo $item['inside']; ?> Rms</td>
                            <td><?php echo $item['oceanview']; ?> Rms</td>
                            <td><?php echo $item['verandah']; ?> Rms</td>
                            <td>₱<?php echo number_format($item['price']); ?></td>
                            <td>
                                <span class="status-badge <?php echo ($item['status'] == 'Active') ? 'status-active' : 'status-soldout'; ?>">
                                    <?php echo strtoupper($item['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_cruise.php?id=<?php echo $item['id']; ?>" class="action-link">Edit</a>
                                <a href="delete_cruise.php?id=<?php echo $item['id']; ?>" class="action-link action-delete" onclick="return confirm('Are you sure you want to delete this cruise?');">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            <p>&copy; 2026 Seavia Cruise Line | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: Inventory Management</p>
        </footer>
    </main>

</body>
</html>