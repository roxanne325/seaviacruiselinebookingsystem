<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Delete Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM entertainment WHERE id = $id");
    header("Location: manage_entertainment.php");
}

// Add/Edit Logic
if (isset($_POST['save_entertainment'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $ships = mysqli_real_escape_string($conn, $_POST['ships']);
    $image = mysqli_real_escape_string($conn, $_POST['image_path']);
    $id = $_POST['ent_id'];

    if (!empty($id)) {
        mysqli_query($conn, "UPDATE entertainment SET title='$title', category='$category', ships='$ships', image_path='$image' WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO entertainment (title, category, ships, image_path) VALUES ('$title', '$category', '$ships', '$image')");
    }
    header("Location: manage_entertainment.php");
}

$result = mysqli_query($conn, "SELECT * FROM entertainment ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Entertainment | Seavia Admin</title>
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
            --btn-edit-color: #2c5282;
            --btn-delete-color: #c53030;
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

        /* --- FORM & TABLE CARDS --- */
        .admin-card { 
            background: white; 
            border-radius: 15px; 
            padding: 30px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            border: 1px solid #eef0f2;
            margin-bottom: 30px;
        }
        .admin-card h4 { color: var(--navy); margin-bottom: 20px; font-size: 18px; border-bottom: 2px solid var(--soft-gray); padding-bottom: 10px; }

        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; color: #777; margin-bottom: 8px; }
        .form-group input { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 14px; transition: 0.3s; }
        .form-group input:focus { border-color: var(--light-blue); box-shadow: 0 0 0 3px rgba(30, 86, 160, 0.1); }

        .btn-save { 
            background: var(--navy); 
            color: white; 
            padding: 12px 30px; 
            border-radius: 30px; 
            border: none;
            font-size: 11px; 
            font-weight: bold; 
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }
        .btn-save:hover { background: var(--light-blue); box-shadow: 0 5px 15px rgba(30, 86, 160, 0.3); }

        .ent-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .ent-table th { text-align: left; padding: 15px; background: var(--soft-gray); font-size: 11px; text-transform: uppercase; color: #777; letter-spacing: 1px; }
        .ent-table td { padding: 15px; border-bottom: 1px solid #f0f2f5; font-size: 14px; vertical-align: middle; }
        .ent-table tr:hover { background-color: #fafbfc; }

        /* --- ACTION BUTTONS --- */
        .action-cell { display: flex; gap: 10px; align-items: center; }
        .btn-action {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 85px;
            padding: 8px 0;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            border-radius: 6px;
            transition: 0.2s;
            border: 1.5px solid;
            background: transparent;
        }
        .btn-edit-outline { color: var(--btn-edit-color); border-color: var(--btn-edit-color); }
        .btn-edit-outline:hover { background-color: #f0f7ff; }
        .btn-delete-outline { color: var(--btn-delete-color); border-color: var(--btn-delete-color); }
        .btn-delete-outline:hover { background-color: #fff5f5; }
        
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
            <li><a href="manageships.php">🛳️ <span>Ship Management</span></a></li>
             <li><a href="managerooms.php">🛌 <span>Stateroom Management</span></a></li>
            <li><a href="manage_entertainment.php" class="active">🎭 <span>Entertainment Hub</span></a></li>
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
                <h2>LIVE SHOWS & <span>ENTERTAINMENT</span></h2>
                <p style="opacity: 0.8; font-size: 14px; margin-top: 10px;">
                    Configure experiences, interactive dining, and deck shows for all ships.
                </p>
            </section>

            <div class="admin-card">
                <h4 id="form-title">Add / Edit Experience</h4>
                <form method="POST">
                    <input type="hidden" name="ent_id" id="ent_id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Show/Venue Title</label>
                            <input type="text" name="title" id="title" placeholder="e.g. Avengers Assemble!" required>
                        </div>
                        <div class="form-group">
                            <label>Image Filename</label>
                            <input type="text" name="image_path" id="image_path" placeholder="e.g. show.jpg" required>
                        </div>
                        <div class="form-group">
                            <label>Category Tags</label>
                            <input type="text" name="category" id="category" placeholder="e.g. Live Shows & Dining" required>
                        </div>
                        <div class="form-group">
                            <label>Assigned Ship(s)</label>
                            <input type="text" name="ships" id="ships" placeholder="e.g. Seavia Destiny" required>
                        </div>
                    </div>
                    <button type="submit" name="save_entertainment" class="btn-save">Save Experience</button>
                    <button type="reset" class="btn-save" style="background:#777; margin-left:10px;" onclick="document.getElementById('ent_id').value=''; document.getElementById('form-title').innerText='Add / Edit Experience'">Clear</button>
                </form>
            </div>

            <div class="admin-card">
                <h4>Entertainment Catalog</h4>
                <table class="ent-table">
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Experience Title</th>
                            <th>Category</th>
                            <th>Ships</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><img src="<?php echo $row['image_path']; ?>" width="60" style="border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);"></td>
                            <td><strong><?php echo $row['title']; ?></strong></td>
                            <td style="color: #666; font-size: 12px;"><?php echo $row['category']; ?></td>
                            <td><span style="background: #eef3f9; padding: 4px 10px; border-radius: 15px; font-size: 11px; color: var(--navy); font-weight: bold;"><?php echo $row['ships']; ?></span></td>
                            <td>
                                <div class="action-cell">
                                    <a href="javascript:void(0)" class="btn-action btn-edit-outline" onclick='editEnt(<?php echo json_encode($row); ?>)'>Edit</a>
                                    <a href="manage_entertainment.php?delete=<?php echo $row['id']; ?>" class="btn-action btn-delete-outline" onclick="return confirm('Are you sure you want to remove this experience?')">Delete</a>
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
        function editEnt(data) {
            document.getElementById('form-title').innerText = "Edit: " + data.title;
            document.getElementById('ent_id').value = data.id;
            document.getElementById('title').value = data.title;
            document.getElementById('image_path').value = data.image_path;
            document.getElementById('category').value = data.category;
            document.getElementById('ships').value = data.ships;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>