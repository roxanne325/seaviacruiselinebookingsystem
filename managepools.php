<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

// Access Control
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- 1. HANDLE DELETE ---
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM pools WHERE id = $id");
    header("Location: managepools.php");
    exit();
}

// --- 2. HANDLE ADD/EDIT (SAVE CHANGES) ---
if (isset($_POST['save_pool'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $ships = mysqli_real_escape_string($conn, $_POST['ships']);
    // FIXED: Changed image_path to image_url to match your database
    $image = mysqli_real_escape_string($conn, $_POST['image_url']); 
    $id = $_POST['pool_id'];

    if (!empty($id)) {
        // FIXED: Using image_url in update
        mysqli_query($conn, "UPDATE pools SET name='$name', category='$category', ships='$ships', image_url='$image' WHERE id=$id");
    } else {
        // FIXED: Using image_url in insert
        mysqli_query($conn, "INSERT INTO pools (name, category, ships, image_url) VALUES ('$name', '$category', '$ships', '$image')");
    }
    header("Location: managepools.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM pools ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pools | Seavia Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --navy: #0d2847; 
            --light-blue: #1e56a0; 
            --white: #ffffff; 
            --sidebar-dark: #1a1a1a; 
            --soft-gray: #f8f9fb; 
            --danger: #eb3b5a; 
            --disney-gold: #c5a059;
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
        
        .admin-card { background: white; border-radius: 12px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 11px; font-weight: bold; color: #777; margin-bottom: 5px; text-transform: uppercase; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }

        .btn-save { background: var(--navy); color: white; padding: 12px 25px; border: none; border-radius: 30px; cursor: pointer; font-weight: bold; font-size: 11px; text-transform: uppercase; transition: 0.3s; }
        .btn-save:hover { background: var(--light-blue); box-shadow: 0 5px 15px rgba(30, 86, 160, 0.3); }
        .btn-clear { background: #777; margin-left: 10px; }

        .table-container { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--navy); color: white; padding: 15px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; color: #444; }
        .pool-thumb { width: 80px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
        
        .action-btns a { text-decoration: none; font-size: 11px; font-weight: bold; margin-right: 15px; text-transform: uppercase; transition: 0.2s; }
        .action-btns a:hover { opacity: 0.7; }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }

        @media (max-width: 768px) { 
            .sidebar { width: 70px; } 
            .logo-text, .admin-profile, .nav-links span { display: none; } 
            .main-content { margin-left: 70px; } 
            .form-grid { grid-template-columns: 1fr; }
        }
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
            <li><a href="managepools.php" class="active">🏊 <span>Pool Facilities</span></a></li>
            <li><a href="manageusers.php">👤 <span>User Accounts</span></a></li>
            <li><a href="view_bookings.php">📅 <span>Live Reservations</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Search pool facilities...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="admin-card">
                <h4 id="form-title" style="margin-bottom: 20px; color: var(--navy); text-transform: uppercase; font-weight: 800; font-size: 15px;">Add / Edit Pool Facility</h4>
                <form method="POST">
                    <input type="hidden" name="pool_id" id="pool_id">
                    <div class="form-grid">
                        <div class="form-group"><label>Pool Name</label><input type="text" name="name" id="name" required placeholder="e.g. Quiet Cove Pool"></div>
                        <div class="form-group"><label>Image Filename</label><input type="text" name="image_url" id="image_url" required placeholder="image.jpg"></div>
                        <div class="form-group"><label>Category</label><input type="text" name="category" id="category" required placeholder="e.g. Family, Adult Only"></div>
                        <div class="form-group"><label>Assigned Ships</label><input type="text" name="ships" id="ships" required placeholder="e.g. Seavia Magic, Seavia Dream"></div>
                    </div>
                    <button type="submit" name="save_pool" class="btn-save">Save Changes</button>
                    <button type="reset" class="btn-save btn-clear" onclick="resetForm()">Clear Form</button>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>Image</th><th>Name</th><th>Category</th><th>Ships</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?php 
                                    $img_src = $row['image_url'];
                                    // If your images are in a folder called 'images', use this:
                                    // $img_src = "images/" . $row['image_url']; 
                                ?>
                                <img src="<?php echo $img_src; ?>" class="pool-thumb" onerror="this.src='placeholder.jpg'">
                            </td>
                            <td><strong><?php echo $row['name']; ?></strong></td>
                            <td><span style="background: #eef0f2; padding: 4px 8px; border-radius: 4px; font-size: 12px;"><?php echo $row['category']; ?></span></td>
                            <td style="color:#666; font-size: 12px;"><?php echo $row['ships']; ?></td>
                            <td class="action-btns">
                                <a href="javascript:void(0)" style="color:var(--light-blue)" onclick='editPool(<?php echo json_encode($row); ?>)'>Edit</a>
                                <a href="managepools.php?delete=<?php echo $row['id']; ?>" style="color:var(--danger)" onclick="return confirm('Delete this pool facility?')">Delete</a>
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
        function editPool(data) {
            document.getElementById('form-title').innerText = "Editing: " + data.name;
            document.getElementById('pool_id').value = data.id;
            document.getElementById('name').value = data.name;
            // FIXED: Reference image_url
            document.getElementById('image_url').value = data.image_url;
            document.getElementById('category').value = data.category;
            document.getElementById('ships').value = data.ships;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        function resetForm() {
            document.getElementById('form-title').innerText = "Add / Edit Pool Facility";
            document.getElementById('pool_id').value = "";
        }
    </script>
</body>
</html>