<?php
session_start();
date_default_timezone_set('Asia/Manila'); 

// Access Control
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- HANDLE DELETE ---
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete_query = "DELETE FROM staterooms WHERE id = $id";
    if(mysqli_query($conn, $delete_query)) {
        header("Location: managerooms.php?msg=deleted");
    } else {
        header("Location: managerooms.php?msg=error");
    }
    exit();
}

// --- HANDLE SAVE (ADD/EDIT) ---
if (isset($_POST['save_room'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $sleeps = mysqli_real_escape_string($conn, $_POST['sleeps']);
    $size = mysqli_real_escape_string($conn, $_POST['sq_ft']); 
    $price = mysqli_real_escape_string($conn, $_POST['price']); 
    $image = mysqli_real_escape_string($conn, $_POST['image_path']);
    $id = $_POST['room_id'];

    if (!empty($id)) {
        $sql = "UPDATE staterooms SET 
                name='$name', 
                category='$category',
                description='$description', 
                sleeps='$sleeps', 
                size='$size', 
                price='$price',
                image='$image' 
                WHERE id=$id";
    } else {
        $sql = "INSERT INTO staterooms (name, category, description, sleeps, size, price, image) 
                VALUES ('$name', '$category', '$description', '$sleeps', '$size', '$price', '$image')";
    }

    if(mysqli_query($conn, $sql)) {
        header("Location: managerooms.php?msg=success");
    } else {
        header("Location: managerooms.php?msg=error");
    }
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM staterooms ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stateroom Management | Seavia Admin</title>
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
        body { display: flex; background-color: #f0f2f5; min-height: 100vh; }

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

        .admin-card { background: white; border-radius: 15px; padding: 30px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        .admin-card h3 { color: var(--navy); margin-bottom: 25px; font-size: 16px; font-weight: 800; text-transform: uppercase; border-left: 4px solid var(--disney-gold); padding-left: 15px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 11px; font-weight: 800; margin-bottom: 8px; color: var(--navy); text-transform: uppercase; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 14px; transition: 0.3s; }
        
        .btn-container { display: flex; gap: 10px; margin-top: 10px; }
        .btn-save { background: var(--navy); color: white; padding: 12px 30px; border: none; border-radius: 30px; cursor: pointer; font-weight: bold; font-size: 11px; text-transform: uppercase; transition: 0.3s; }
        .btn-save:hover { background: var(--light-blue); transform: translateY(-2px); }
        .btn-cancel { background: #666; color: white; padding: 12px 30px; border: none; border-radius: 30px; cursor: pointer; font-weight: bold; font-size: 11px; text-transform: uppercase; }

        .table-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--soft-gray); color: var(--navy); padding: 18px; text-align: left; font-size: 11px; font-weight: 800; text-transform: uppercase; border-bottom: 2px solid #eee; }
        td { padding: 18px; border-bottom: 1px solid #eee; font-size: 14px; }
        .room-thumb { width: 100px; height: 65px; object-fit: cover; border-radius: 8px; }
        
        .action-links { display: flex; gap: 10px; }
        .action-links a { text-decoration: none; font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 8px 20px; border-radius: 6px; transition: 0.2s; min-width: 80px; text-align: center; }
        .edit-link { color: var(--navy); border: 1px solid var(--navy); }
        .delete-link { color: var(--danger); border: 1px solid var(--danger); }
        .edit-link:hover { background: var(--navy); color: white; }
        .delete-link:hover { background: var(--danger); color: white; }

        footer { background: var(--navy); padding: 25px; text-align: center; color: white; font-size: 12px; margin-top: auto; }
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
            <li><a href="managerooms.php" class="active">🛌 <span>Stateroom Management</span></a></li>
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
                <input type="text" placeholder="Search staterooms...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="admin-card">
                <h3 id="form-title">Add New Room Category</h3>
                <form method="POST">
                    <input type="hidden" name="room_id" id="room_id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Room Name</label>
                            <input type="text" name="name" id="name" placeholder="e.g. Royal Balcony Suite" required>
                        </div>
                        <div class="form-group">
                            <label>Category (Tab)</label>
                            <select name="category" id="category" required>
                                <option value="Inside">Inside</option>
                                <option value="Oceanview">Oceanview</option>
                                <option value="Verandah">Verandah</option>
                                <option value="Concierge">Concierge</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Price (PHP)</label>
                            <input type="number" step="0.01" name="price" id="price" placeholder="e.g. 150000.00" required>
                        </div>
                        <div class="form-group">
                            <label>Capacity</label>
                            <input type="number" name="sleeps" id="sleeps" placeholder="Number of guests">
                        </div>
                        <div class="form-group">
                            <label>Square Footage</label>
                            <input type="number" name="sq_ft" id="sq_ft" placeholder="Size in sq. ft.">
                        </div>
                        <div class="form-group">
                            <label>Image Filename</label>
                            <input type="text" name="image_path" id="image_path" placeholder="room.jpg" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" id="description" rows="3"></textarea>
                    </div>
                    <div class="btn-container">
                        <button type="submit" name="save_room" class="btn-save">Save Category</button>
                        <button type="reset" onclick="resetForm()" class="btn-cancel">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Category & Name</th>
                            <th>Price (PHP)</th>
                            <th>Capacity/Size</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" class="room-thumb" onerror="this.src='https://via.placeholder.com/100x60'">
                            </td>
                            <td>
                                <span style="font-size:10px; color:var(--disney-gold); font-weight:bold;"><?php echo strtoupper($row['category']); ?></span><br>
                                <strong style="color:var(--navy)"><?php echo htmlspecialchars($row['name']); ?></strong>
                            </td>
                            <td>₱<?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo $row['sleeps']; ?> Guests | <?php echo $row['size']; ?> sq ft</td>
                            <td class="action-links">
                                <a href="javascript:void(0)" class="edit-link" onclick='editRoom(<?php echo json_encode($row); ?>)'>EDIT</a>
                                <a href="managerooms.php?delete=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Delete this?')">DELETE</a>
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
        function editRoom(data) {
            document.getElementById('form-title').innerText = "Edit Room: " + data.name;
            document.getElementById('room_id').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('category').value = data.category;
            document.getElementById('price').value = data.price;
            document.getElementById('description').value = data.description;
            document.getElementById('sleeps').value = data.sleeps;
            document.getElementById('sq_ft').value = data.size; 
            document.getElementById('image_path').value = data.image;
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        function resetForm() {
            document.getElementById('form-title').innerText = "Add New Room Category";
            document.getElementById('room_id').value = "";
        }
    </script>
</body>
</html>