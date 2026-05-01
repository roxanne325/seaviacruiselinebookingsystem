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

// --- HANDLE DELETE USER ---
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Prevent admin from deleting themselves
    if($id != $_SESSION['user_id']) {
        $delete_query = "DELETE FROM users WHERE id = $id";
        if(mysqli_query($conn, $delete_query)) {
            header("Location: manageusers.php?msg=deleted");
        } else {
            header("Location: manageusers.php?msg=error");
        }
    } else {
        header("Location: manageusers.php?msg=self_delete");
    }
    exit();
}

// --- HANDLE ROLE UPDATE ---
if(isset($_POST['update_role'])) {
    $id = (int)$_POST['user_id'];
    $new_role = mysqli_real_escape_string($conn, $_POST['role']);
    
    $update_query = "UPDATE users SET role='$new_role' WHERE id=$id";
    if(mysqli_query($conn, $update_query)) {
        header("Location: manageusers.php?msg=updated");
    } else {
        header("Location: manageusers.php?msg=error");
    }
    exit();
}

// Fetch all users
$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Seavia Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --navy: #0d2847;
            --light-blue: #1e56a0;
            --white: #ffffff;
            --sidebar-dark: #1a1a1a; 
            --disney-gold: #c5a059;
            --danger: #eb3b5a;
            --success: #27ae60;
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
        .page-header h2 { color: var(--navy); font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }

        .table-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #eef0f2; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fb; padding: 18px 25px; text-align: left; font-size: 12px; font-weight: 800; color: #888; text-transform: uppercase; border-bottom: 2px solid #f1f1f1; }
        td { padding: 18px 25px; font-size: 14px; border-bottom: 1px solid #f1f1f1; vertical-align: middle; }
        
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; background: #f0f2f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--light-blue); border: 1px solid #ddd; }
        
        .role-badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .role-admin { background: #fff4e5; color: #ff9800; }
        .role-user { background: #e3f2fd; color: #2196f3; }

        .action-btns { display: flex; gap: 10px; }
        .btn-delete { color: var(--danger); text-decoration: none; font-weight: bold; font-size: 12px; transition: 0.3s; }
        .btn-delete:hover { opacity: 0.7; }

        .role-select { padding: 5px; border-radius: 5px; border: 1px solid #ddd; font-size: 12px; outline: none; }
        .btn-update { background: var(--navy); color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 10px; text-transform: uppercase; font-weight: bold; }

        .alert { padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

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
            <li><a href="managerooms.php">🛌 <span>Stateroom Management</span></a></li>
            <li><a href="manage_entertainment.php">🎭 <span>Entertainment Hub</span></a></li>
            <li><a href="managedining.php">🍴 <span>Dining Services</span></a></li>
            <li><a href="managepools.php">🏊 <span>Pool Facilities</span></a></li>
            <li><a href="manageusers.php" class="active">👤 <span>User Accounts</span></a></li>
            <li><a href="view_bookings.php">📅 <span>Live Reservations</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Search system users...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <div class="container">
            <div class="page-header">
                <h2>User Account Management</h2>
                <p style="color: #666; font-size: 14px; margin-top: 5px;">Manage administrative roles and monitor system registrations.</p>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <?php if($_GET['msg'] == 'deleted'): ?>
                    <div class="alert alert-success">User deleted successfully.</div>
                <?php elseif($_GET['msg'] == 'updated'): ?>
                    <div class="alert alert-success">User role updated.</div>
                <?php elseif($_GET['msg'] == 'self_delete'): ?>
                    <div class="alert alert-danger">Security Error: You cannot delete your own account.</div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>User Details</th>
                            <th>Mobile</th>
                            <th>Current Role</th>
                            <th>Change Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar"><?php echo substr($user['full_name'], 0, 1); ?></div>
                                    <div>
                                        <div style="font-weight: bold; color: var(--navy);"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                        <div style="font-size: 12px; color: #888;"><?php echo htmlspecialchars($user['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['mobile']); ?></td>
                            <td>
                                <span class="role-badge <?php echo ($user['role'] == 'admin') ? 'role-admin' : 'role-user'; ?>">
                                    <?php echo $user['role']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display: flex; gap: 5px;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" class="role-select">
                                        <option value="user" <?php if($user['role'] == 'user') echo 'selected'; ?>>User</option>
                                        <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                    </select>
                                    <button type="submit" name="update_role" class="btn-update">Update</button>
                                </form>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="manageusers.php?delete=<?php echo $user['id']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Are you sure you want to remove this user from the system?')">
                                        <i class="fas fa-user-times"></i> REMOVE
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
</body>
</html>