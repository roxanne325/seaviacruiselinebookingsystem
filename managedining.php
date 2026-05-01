<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

// Access Control
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// --- 1. HANDLE DELETE LOGIC ---
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM dining WHERE id = $id");
    header("Location: managedining.php");
    exit();
}

// --- 2. HANDLE ADD/EDIT LOGIC (SAVE CHANGES) ---
if (isset($_POST['save_dining'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $ships = mysqli_real_escape_string($conn, $_POST['ships']);
    $image = mysqli_real_escape_string($conn, $_POST['image_path']);
    $id = $_POST['dining_id'];

    if (!empty($id)) {
        // Update existing record
        mysqli_query($conn, "UPDATE dining SET title='$title', category='$category', ships='$ships', image_path='$image' WHERE id=$id");
    } else {
        // Insert new record
        mysqli_query($conn, "INSERT INTO dining (title, category, ships, image_path) VALUES ('$title', '$category', '$ships', '$image')");
    }
    header("Location: managedining.php");
    exit();
}

// Fetch Dining Records to display in the table
$result = mysqli_query($conn, "SELECT * FROM dining ORDER BY id DESC");
$total_dining = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dining | Seavia Admin</title>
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
            /* Action Button Colors */
            --btn-edit: #2c5282;
            --btn-delete: #c53030;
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
        .admin-card h4 { color: var(--navy); margin-bottom: 20px; font-size: 18px; border-bottom: 2px solid var(--soft-gray); padding-bottom: 10px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; color: #777; margin-bottom: 8px; }
        .form-group input { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #ddd; outline: none; font-size: 14px; transition: 0.3s; }
        
        .btn-save { background: var(--navy); color: white; padding: 12px 30px; border-radius: 30px; border: none; font-size: 11px; font-weight: bold; cursor: pointer; transition: 0.3s; text-transform: uppercase; }
        .btn-save:hover { background: var(--light-blue); box-shadow: 0 5px 15px rgba(30, 86, 160, 0.3); }

        .table-container { background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead { background: var(--soft-gray); color: #777; }
        th { padding: 15px 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 15px 20px; border-bottom: 1px solid #eee; font-size: 14px; color: #444; vertical-align: middle; }
        .dining-thumb { width: 60px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }

        .action-cell { display: flex; gap: 10px; align-items: center; }
        .btn-action-outline {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 85px; 
            padding: 7px 0;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            border-radius: 6px;
            transition: 0.2s;
            background: transparent;
            border: 1.5px solid;
        }

        .btn-edit-outline { color: var(--btn-edit); border-color: var(--btn-edit); }
        .btn-edit-outline:hover { background-color: #f0f7ff; }
        .btn-delete-outline { color: var(--btn-delete); border-color: var(--btn-delete); }
        .btn-delete-outline:hover { background-color: #fff5f5; }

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
            <li><a href="manage_pricing.php">💰 <span>Tariff & Scheduling</span></a></li>
            <li><a href="manageships.php">🛳️ <span>Ship Management</span></a></li>
             <li><a href="managerooms.php">🛌 <span>Stateroom Management</span></a></li>
            <li><a href="manage_entertainment.php">🎭 <span>Entertainment Hub</span></a></li>
            <li><a href="managedining.php" class="active">🍴 <span>Dining Services</span></a></li>
            <li><a href="managepools.php">🏊 <span>Pool Facilities</span></a></li>
            <li><a href="manageusers.php">👤 <span>User Accounts</span></a></li>
            <li><a href="view_bookings.php">📅 <span>Live Reservations</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Search dining venues...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="admin-card">
                <h4 id="form-title">Add / Edit Dining Venue</h4>
                <form method="POST">
                    <input type="hidden" name="dining_id" id="dining_id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Venue Title</label>
                            <input type="text" name="title" id="title" placeholder="e.g. 1923" required>
                        </div>
                        <div class="form-group">
                            <label>Image Path (Filename)</label>
                            <input type="text" name="image_path" id="image_path" placeholder="e.g. dining1.jpg" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" id="category" placeholder="e.g. Casual Dining" required>
                        </div>
                        <div class="form-group">
                            <label>Assigned Ships</label>
                            <input type="text" name="ships" id="ships" placeholder="e.g. Seavia Destiny, Seavia Wish" required>
                        </div>
                    </div>
                    <button type="submit" name="save_dining" class="btn-save">Save Changes</button>
                    <button type="reset" class="btn-save" style="background:#777; margin-left:10px;" onclick="resetDiningForm()">Clear</button>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Venue Name</th>
                            <th>Category</th>
                            <th>Ships</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($total_dining > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><img src="<?php echo $row['image_path']; ?>" class="dining-thumb" onerror="this.src='placeholder.jpg'"></td>
                                <td style="font-weight: bold; color: var(--navy);"><?php echo $row['title']; ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td style="font-size: 12px; color: #777;"><?php echo $row['ships']; ?></td>
                                <td>
                                    <div class="action-cell">
                                        <a href="javascript:void(0)" class="btn-action-outline btn-edit-outline" onclick='editDining(<?php echo json_encode($row); ?>)'>Edit</a>
                                        <a href="managedining.php?delete=<?php echo $row['id']; ?>" class="btn-action-outline btn-delete-outline" onclick="return confirm('Are you sure?')">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align: center; padding: 40px;">No venues found.</td></tr>
                        <?php endif; ?>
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
        function editDining(data) {
            document.getElementById('form-title').innerText = "Edit: " + data.title;
            document.getElementById('dining_id').value = data.id;
            document.getElementById('title').value = data.title;
            document.getElementById('image_path').value = data.image_path;
            document.getElementById('category').value = data.category;
            document.getElementById('ships').value = data.ships;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetDiningForm() {
            document.getElementById('form-title').innerText = "Add / Edit Dining Venue";
            document.getElementById('dining_id').value = "";
        }
    </script>
</body>
</html>