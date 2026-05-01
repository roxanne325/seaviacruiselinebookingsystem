<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Security Check: Only allow Admins
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle making someone an admin
if(isset($_GET['make_admin'])) {
    $id = intval($_GET['make_admin']);
    mysqli_query($conn, "UPDATE users SET role='admin' WHERE id=$id");
    header("Location: user_management.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Seavia Admin</title>
    <style>
        :root {
            --navy: #0d2847;
            --light-blue: #1e56a0;
            --white: #ffffff;
            --sidebar-dark: #1a1a1a; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body { display: flex; background-color: #f4f7f6; min-height: 100vh; overflow-x: hidden; }

        /* --- SIDEBAR (Consistent with Dashboard) --- */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-dark);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .logo-section { 
            padding: 25px 15px; 
            background-color: #000; 
            display: flex; 
            flex-direction: row; 
            align-items: center; 
            justify-content: flex-start;
            gap: 12px;
        }

        .logo-section img { width: 65px; height: auto; } 

        .logo-text { text-align: left; }
        .logo-text h1 { font-size: 18px; letter-spacing: 1px; color: white; line-height: 1.2; }
        .logo-text span { font-size: 10px; opacity: 0.7; color: white; display: block; text-transform: uppercase; }

        .admin-profile {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .admin-profile .avatar {
            width: 70px; height: 70px;
            background: #333;
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 25px; border: 2px solid var(--light-blue);
        }

        .nav-links { list-style: none; margin-top: 10px; }
        .nav-links li a {
            display: block; padding: 15px 25px;
            color: #ccc; text-decoration: none;
            font-size: 13px; font-weight: 500; transition: 0.3s;
        }
        .nav-links li a:hover, .nav-links li a.active {
            color: white; background: var(--light-blue);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

        .top-header {
            background: var(--navy);
            padding: 15px 40px;
            display: flex; justify-content: center; align-items: center;
            position: sticky; top: 0; z-index: 99;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .search-container { position: relative; width: 100%; max-width: 600px; }
        .search-container input {
            width: 100%; padding: 10px 45px 10px 20px;
            border-radius: 25px; border: none; outline: none;
            background: rgba(255, 255, 255, 0.15); color: white; font-size: 14px;
        }
        .search-icon { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); color: white; }

        /* --- USER MANAGEMENT SECTION --- */
        .admin-section { padding: 30px; }
        .card { 
            background: white; 
            border-radius: 8px; 
            padding: 25px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-top: 4px solid var(--light-blue);
        }
        h2 { color: var(--navy); margin-bottom: 20px; font-size: 22px; }

        /* --- TABLE STYLES --- */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f8f9fa; color: var(--navy); text-transform: uppercase; font-size: 12px; }
        
        .role-badge { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 11px; 
            font-weight: bold; 
            display: inline-block;
        }
        .admin { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .user { background: #e2e3e5; color: #383d41; }

        .btn-small { 
            font-size: 11px; 
            padding: 6px 12px; 
            background: var(--navy); 
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
            transition: 0.3s;
        }
        .btn-small:hover { background: var(--light-blue); }

        footer {
            background: var(--navy); padding: 25px;
            text-align: center; color: white;
            font-size: 12px; margin-top: auto;
        }

        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .logo-text, .admin-profile, .nav-links span { display: none; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo-section">
            <img src="logo.png" alt="Seavia Logo">
            <div class="logo-text">
                <h1>SEAVIA</h1>
                <span>ADMIN PANEL</span>
            </div>
        </div>

        <div class="admin-profile">
            <div class="avatar">👤</div>
            <p style="font-size: 14px; font-weight: bold;">ADMINISTRATOR</p>
            <p style="font-size: 11px; color: var(--light-blue);">Online</p>
        </div>

        <ul class="nav-links">
            <li><a href="admindashboard.php">📊 <span>Dashboard</span></a></li>
            <li><a href="manage_cruises.php">🚢 <span>Manage Cruises</span></a></li>
            <li><a href="view_bookings.php">📅 <span>View All Bookings</span></a></li>
            <li><a href="user_management.php" class="active">👥 <span>User Management</span></a></li>
            <li><a href="logout.php">🚪 <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-container">
                <input type="text" placeholder="Search users by name or email...">
                <span class="search-icon">🔍</span>
            </div>
        </header>

        <section class="admin-section">
            <div class="card">
                <h2>Registered Accounts</h2>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($conn, "SELECT id, full_name, email, role FROM users");
                            while($row = mysqli_fetch_assoc($result)) {
                                $roleClass = ($row['role'] == 'admin') ? 'admin' : 'user';
                                echo "<tr>
                                    <td><b>#{$row['id']}</b></td>
                                    <td>" . htmlspecialchars($row['full_name']) . "</td>
                                    <td>" . htmlspecialchars($row['email']) . "</td>
                                    <td><span class='role-badge $roleClass'>" . strtoupper($row['role']) . "</span></td>
                                    <td>";
                                    if($row['role'] !== 'admin') {
                                        echo "<a href='user_management.php?make_admin={$row['id']}' class='btn-small'>Make Admin</a>";
                                    } else {
                                        echo "<span style='color: #999; font-size: 11px;'>No Actions</span>";
                                    }
                                echo "</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <footer>
            <p>&copy; 2026 Seavia Cruise Booking System | All Rights Reserved</p>
            <p style="margin-top: 5px; opacity: 0.6;">Admin Control Level: High Security</p>
        </footer>
    </main>

</body>
</html>