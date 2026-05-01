<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Security Check
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// --- LOGIC: DELETE ---
if(isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM destinations WHERE id = $id");
    header("Location: manage_cruises.php");
    exit();
}

// --- LOGIC: ADD / EDIT ---
if(isset($_POST['save_destination'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $id = $_POST['destination_id'];

    if(empty($id)) {
        mysqli_query($conn, "INSERT INTO destinations (name, description) VALUES ('$name', '$desc')");
    } else {
        mysqli_query($conn, "UPDATE destinations SET name='$name', description='$desc' WHERE id=$id");
    }
    header("Location: manage_cruises.php");
    exit();
}

$db_result = mysqli_query($conn, "SELECT * FROM destinations");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cruises | Seavia Admin</title>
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
        
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        
        h2 { color: var(--navy); font-size: 22px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        h2::before { content: ''; width: 4px; height: 24px; background: var(--disney-gold); border-radius: 2px; }

        .btn-add-main { background: var(--success); color: white; border: none; padding: 12px 25px; border-radius: 30px; cursor: pointer; font-weight: bold; transition: 0.3s; font-size: 11px; text-transform: uppercase; }
        .btn-add-main:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3); }

        .table-responsive { border-radius: 12px; overflow: hidden; border: 1px solid #f0f0f0; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #fcfcfc; color: #888; text-transform: uppercase; font-size: 11px; font-weight: 800; padding: 18px 20px; text-align: left; border-bottom: 2px solid #f0f0f0; }
        td { padding: 20px; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #444; }

        .btn-edit { color: #1e56a0; font-weight: 800; text-decoration: none; background: white; border: 1.5px solid #1e56a0; cursor: pointer; font-size: 11px; padding: 8px 18px; border-radius: 6px; display: inline-block; margin-right: 10px; transition: 0.2s; }
        .btn-edit:hover { background: #f0f4f8; }

        .btn-delete-link { color: #b33939; font-weight: 800; text-decoration: none; background: white; border: 1.5px solid #b33939; font-size: 11px; padding: 8px 18px; border-radius: 6px; display: inline-block; transition: 0.2s; }
        .btn-delete-link:hover { background: #fff5f5; }

        .modal { display: none; position: fixed; z-index: 200; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 10% auto; padding: 30px; border-radius: 15px; width: 450px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); }
        .modal-content input, .modal-content textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1.5px solid #eee; border-radius: 8px; background: var(--soft-gray); outline: none; font-size: 14px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }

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
            <li><a href="manage_cruises.php" class="active">🚢 <span>Cruise Inventory</span></a></li>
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
                <input type="text" placeholder="Search system registry...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="card">
                <div class="section-header">
                    <h2>Manage Cruise Destinations</h2>
                    <button class="btn-add-main" onclick="openAddModal()">+ ADD NEW DESTINATION</button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Destination</th>
                                <th>Description</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($db_result)): ?>
                            <tr>
                                <td style="font-weight: 700; color: var(--navy);"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td style="max-width: 500px; color: #666; line-height: 1.5;"><?php echo htmlspecialchars($row['description']); ?></td>
                                <td style="text-align: center;">
                                    <button class="btn-edit" onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', '<?php echo addslashes($row['description']); ?>')">EDIT</button>
                                    <a href="?delete_id=<?php echo $row['id']; ?>" class="btn-delete-link" onclick="return confirm('Delete this destination?')">DELETE</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="destModal" class="modal">
            <div class="modal-content">
                <h3 id="modalTitle" style="color: var(--navy); margin-bottom: 10px; text-transform: uppercase; font-size: 16px;">Manage Destination</h3>
                <form method="POST">
                    <input type="hidden" name="destination_id" id="modal_dest_id">
                    <label style="font-size: 11px; font-weight: bold; color: #888;">DESTINATION NAME</label>
                    <input type="text" name="name" id="modal_dest_name" placeholder="e.g. Boracay Island" required>
                    
                    <label style="font-size: 11px; font-weight: bold; color: #888;">DESCRIPTION</label>
                    <textarea name="description" id="modal_dest_desc" placeholder="Enter itinerary details..." rows="5" required></textarea>
                    
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal()" style="background:#888; color:white; border:none; padding:10px 20px; border-radius:30px; cursor:pointer; font-size: 11px; font-weight: bold;">CANCEL</button>
                        <button type="submit" name="save_destination" style="background:var(--navy); color:white; border:none; padding:10px 20px; border-radius:30px; cursor:pointer; font-size: 11px; font-weight: bold;">SAVE CHANGES</button>
                    </div>
                </form>
            </div>
        </div>

        <footer>
            <p>&copy; 2026 Seavia Cruise Booking System | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: High Security</p>
        </footer>
    </main>

    <script>
        const modal = document.getElementById("destModal");
        function openAddModal() {
            document.getElementById("modalTitle").innerText = "Add New Destination";
            document.getElementById("modal_dest_id").value = "";
            document.getElementById("modal_dest_name").value = "";
            document.getElementById("modal_dest_desc").value = "";
            modal.style.display = "block";
        }
        function openEditModal(id, name, desc) {
            document.getElementById("modalTitle").innerText = "Edit Destination";
            document.getElementById("modal_dest_id").value = id;
            document.getElementById("modal_dest_name").value = name;
            document.getElementById("modal_dest_desc").value = desc;
            modal.style.display = "block";
        }
        function closeModal() { modal.style.display = "none"; }
        window.onclick = function(event) { if (event.target == modal) closeModal(); }
    </script>
</body>
</html>