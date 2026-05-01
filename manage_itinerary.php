<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

// Access Control
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");


// Save or Update
if (isset($_POST['save_itinerary'])) {
    $id = $_POST['id'];
    $day = mysqli_real_escape_string($conn, $_POST['day_number']);
    $loc = mysqli_real_escape_string($conn, $_POST['location']);
    $time = mysqli_real_escape_string($conn, $_POST['time_info']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $acts = mysqli_real_escape_string($conn, $_POST['activities']);
    $img = mysqli_real_escape_string($conn, $_POST['image_path']);

    if ($id == "") {
        $query = "INSERT INTO cruise_itinerary (day_number, location, time_info, description, activities, image_path) VALUES ('$day', '$loc', '$time', '$desc', '$acts', '$img')";
    } else {
        $query = "UPDATE cruise_itinerary SET day_number='$day', location='$loc', time_info='$time', description='$desc', activities='$acts', image_path='$img' WHERE id=$id";
    }
    mysqli_query($conn, $query);
    header("Location: manage_itinerary.php"); 
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM cruise_itinerary WHERE id=$id");
    header("Location: manage_itinerary.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itinerary Logistics | Seavia Admin</title>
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
        
        .content-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; margin-bottom: 30px; }
        .content-card h3 { color: var(--navy); margin-bottom: 20px; font-size: 18px; text-transform: uppercase; border-bottom: 2px solid var(--soft-gray); padding-bottom: 10px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 3; }
        
        input, textarea { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; }
        input:focus, textarea:focus { border-color: var(--light-blue); }
        label { font-size: 12px; font-weight: bold; color: #555; text-transform: uppercase; }

        .btn-save { background: var(--navy); color: white; padding: 12px 30px; border: none; border-radius: 25px; cursor: pointer; font-weight: bold; text-transform: uppercase; font-size: 12px; margin-top: 20px; transition: 0.3s; }
        .btn-save:hover { background: var(--light-blue); box-shadow: 0 5px 15px rgba(30, 86, 160, 0.3); }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th { background: var(--soft-gray); color: var(--navy); padding: 15px; text-align: left; font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #ddd; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #444; vertical-align: top; }
        
        .action-btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 11px; font-weight: bold; margin-right: 5px; cursor: pointer; border: none; }
        .edit-btn { background: var(--disney-gold); color: white; }
        .delete-btn { background: var(--danger); color: white; }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }

        @media (max-width: 768px) { .sidebar { width: 70px; } .logo-text, .admin-profile, .nav-links span { display: none; } .main-content { margin-left: 70px; } .form-grid { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }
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
            <li><a href="manage_itinerary.php" class="active">🗓️ <span>Itinerary Logistics</span></a></li>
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
                <input type="text" placeholder="Search itinerary logs...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <h2 style="margin-bottom: 20px; color: var(--navy); font-weight: 800;">ITINERARY LOGISTICS</h2>

            <div class="content-card">
                <h3>Editor / Entry Form</h3>
                <form method="POST">
                    <input type="hidden" name="id" id="f-id">
                    <div class="form-grid">
                        <div>
                            <label>Day / Duration</label>
                            <input type="text" name="day_number" id="f-day" placeholder="e.g. 1 or 2-3" required>
                        </div>
                        <div>
                            <label>Location / Port</label>
                            <input type="text" name="location" id="f-loc" placeholder="City, Country" required>
                        </div>
                        <div>
                            <label>Timing Info</label>
                            <input type="text" name="time_info" id="f-time" placeholder="e.g. Aboard: 4:00 PM" required>
                        </div>
                        <div class="full-width">
                            <label>Cover Image Filename</label>
                            <input type="text" name="image_path" id="f-img" placeholder="e.g. galveston_port.jpg">
                        </div>
                        <div class="full-width">
                            <label>Description</label>
                            <textarea name="description" id="f-desc" rows="3" placeholder="Describe the day's events..."></textarea>
                        </div>
                        <div class="full-width">
                            <label>Activities (One per line)</label>
                            <textarea name="activities" id="f-acts" rows="4" placeholder="Activity 1&#10;Activity 2&#10;Activity 3"></textarea>
                        </div>
                    </div>
                    <button type="submit" name="save_itinerary" class="btn-save">Synchronize Itinerary</button>
                    <button type="reset" class="btn-save" style="background:#7f8c8d; margin-left:10px;">Clear Form</button>
                </form>
            </div>

            <div class="content-card">
                <h3>Live Registry</h3>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 80px;">Day</th>
                            <th>Port / Location</th>
                            <th>Timeline</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM cruise_itinerary ORDER BY id ASC");
                        while ($row = mysqli_fetch_assoc($res)) {
                            // Prepare data for JS
                            $clean_row = json_encode($row);
                            echo "<tr>
                                <td><b>{$row['day_number']}</b></td>
                                <td>
                                    <span style='color:var(--light-blue); font-weight:bold;'>{$row['location']}</span><br>
                                    <small style='color:#888;'>Image: {$row['image_path']}</small>
                                </td>
                                <td>{$row['time_info']}</td>
                                <td>
                                    <button class='action-btn edit-btn' onclick='populateForm($clean_row)'>Edit</button>
                                    <a href='?delete={$row['id']}' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to remove this day?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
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
        function populateForm(data) {
            document.getElementById('f-id').value = data.id;
            document.getElementById('f-day').value = data.day_number;
            document.getElementById('f-loc').value = data.location;
            document.getElementById('f-time').value = data.time_info;
            document.getElementById('f-desc').value = data.description;
            document.getElementById('f-acts').value = data.activities;
            document.getElementById('f-img').value = data.image_path;
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>