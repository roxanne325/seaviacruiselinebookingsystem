<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['room'])) {
    $_SESSION['staterooms_data'] = $_POST['room'];
    
    $total_adults = 0;
    $total_children = 0;
    $total_rooms = count($_POST['room']);

    foreach ($_POST['room'] as $room) {
        $total_adults += (int)$room['adults'];
        $total_children += (int)$room['children'];
    }

    $_SESSION['total_adults'] = $total_adults;
    $_SESSION['total_children'] = $total_children;
    $_SESSION['total_rooms'] = $total_rooms;

    if (isset($_POST['ship_id'])) {
        $ship_id = (int)$_POST['ship_id'];
        $_SESSION['ship_id'] = $ship_id; 
        $new_passengers = $total_adults + $total_children;
        $update_query = "UPDATE ships SET current_passengers = current_passengers + $new_passengers WHERE id = $ship_id";
        mysqli_query($conn, $update_query);
    }
}

$display_adults = $_SESSION['total_adults'] ?? 0;
$display_children = $_SESSION['total_children'] ?? 0;
$display_rooms = $_SESSION['total_rooms'] ?? 1;

function getRoomsByCategory($conn, $category) {
    $stmt = $conn->prepare("SELECT * FROM staterooms WHERE category = ? ORDER BY price ASC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    return $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Stateroom | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --accent-teal: #00a4bd;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-dark: rgba(9, 29, 54, 0.85);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --border-light: #e0e0e0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f9; color: #333; overflow-x: hidden; }

        header { position: sticky; top: 0; z-index: 1000; background-color: var(--navy); box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .main-nav { padding: 0 40px; display: flex; justify-content: space-between; align-items: center; height: 80px; }
        
        .logo-container { flex: 1; display: flex; justify-content: flex-start; }
        .logo-section { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--white); }
        .logo-section img { width: 55px; height: auto; }
        .logo-text { display: flex; flex-direction: column; line-height: 1; }
        .logo-text h1 { font-size: 18px; letter-spacing: 1px; font-weight: 900; margin: 0; color: var(--white); }
        .logo-text span { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; font-weight: 600; color: var(--white); opacity: 0.9; }

        .nav-menu-container { flex: 2; display: flex; justify-content: center; height: 100%; }
        .nav-menu { display: flex; list-style: none; height: 100%; align-items: center; gap: 5px; }
        .nav-item { position: relative; height: 100%; display: flex; align-items: center; }
        .nav-link { padding: 0 12px; color: var(--white); text-decoration: none; font-weight: 600; font-size: 12px; height: 100%; display: flex; align-items: center; transition: 0.2s; text-transform: uppercase; white-space: nowrap; }
        .nav-item:hover .nav-link { background: rgba(255, 255, 255, 0.1); border-bottom: 3px solid var(--white); }

        .auth-container { flex: 1; display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
        .auth-btn { background-color: var(--btn-blue); color: var(--white) !important; padding: 8px 18px !important; border-radius: 20px; font-size: 11px !important; font-weight: 700 !important; text-decoration: none; text-transform: uppercase; transition: 0.3s; }
        .auth-btn:hover { background-color: #1a4685; }
        .cart-link { color: var(--white); text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; display: flex; align-items: center; gap: 5px; }

        .dropdown-content { position: absolute; top: 80px; left: 50%; transform: translateX(-50%) translateY(10px); background-color: var(--dropdown-bg); min-width: 240px; box-shadow: 0 15px 30px rgba(0,0,0,0.2); border-radius: 0 0 8px 8px; padding: 20px; opacity: 0; visibility: hidden; transition: all 0.3s ease; display: flex; flex-direction: column; gap: 8px; }
        .nav-item:hover .dropdown-content { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .dropdown-group h4 { font-size: 11px; text-transform: uppercase; color: #777; margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 4px; }
        .dropdown-content a { color: var(--navy); text-decoration: none; font-size: 13px; padding: 6px 0; display: block; transition: 0.2s; text-align: left; }
        .dropdown-content a:hover { color: var(--light-blue); padding-left: 8px; background: #f8f9fa; }

        .booking-path { background: #fff; padding: 15px 10%; border-bottom: 1px solid var(--border-light); }
        .back-link { color: var(--accent-teal); text-decoration: none; font-size: 14px; font-weight: 600; }
        .itinerary-title { margin-top: 10px; font-size: 18px; color: var(--navy); font-weight: 700; }

        .container { display: grid; grid-template-columns: 300px 1fr; min-height: 80vh; }
        .sidebar { background: #fff; border-right: 1px solid var(--border-light); padding: 30px 20px; }
        .stateroom-label { border: 2px solid var(--accent-teal); border-radius: 8px; padding: 15px; color: var(--navy); }
        
        .tabs-header { display: flex; border-bottom: 1px solid var(--border-light); background: #fff; position: sticky; top: 80px; z-index: 10; }
        .tab-item { flex: 1; padding: 20px; text-align: center; cursor: pointer; border-bottom: 4px solid transparent; transition: 0.3s; }
        .tab-item.active { border-bottom-color: var(--accent-teal); }
        .tab-item h4 { font-size: 16px; color: var(--navy); }

        .stateroom-section { display: none; padding: 40px; animation: fadeIn 0.4s ease; }
        .stateroom-section.active { display: block; }

        .room-card { display: flex; border: 1px solid var(--border-light); border-radius: 12px; margin-bottom: 25px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: #fff; }
        .room-img { width: 300px; background-size: cover; background-position: center; min-height: 200px; background-repeat: no-repeat; }
        .room-details { flex: 1; padding: 25px; }
        .price-box { width: 250px; padding: 25px; border-left: 1px solid var(--border-light); text-align: right; background: #fafafa; display: flex; flex-direction: column; justify-content: center; align-items: flex-end; }
        
        .price-php { font-size: 22px; font-weight: 800; color: var(--navy); }
        .btn-select { background: var(--btn-blue); color: white; padding: 10px 25px; border-radius: 20px; text-decoration: none; font-weight: 700; transition: 0.3s; font-size: 13px; }
        .btn-select:hover { background: #1a4685; transform: scale(1.05); }

        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; }
        .footer-links { margin-bottom: 25px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; transition: 0.3s; }
        .footer-links a:hover { opacity: 1; color: var(--light-blue); }
        footer p { font-size: 11px; opacity: 0.5; margin-top: 20px; text-transform: uppercase; letter-spacing: 1px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>

<header>
    <nav class="main-nav">
        <div class="logo-container">
            <a href="index.php" class="logo-section">
                <img src="logo.png" alt="Seavia Logo">
                <div class="logo-text"><h1>SEAVIA</h1><span>Cruise Line PH</span></div>
            </a>
        </div>
         <div class="nav-menu-container">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="whyseavia.php" class="nav-link">Cruise with Seavia</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Explore Seavia</h4>
                            <a href="whyseavia.php">Why Cruise with Seavia</a>
                            <a href="whatincluded.php">What's Included</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="ships.php" class="nav-link">Our Ships</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Explore Our Ships</h4>
                            <a href="ships.php">Ships Overview</a>
                            <a href="seavia_adventure.php">Seavia Adventure</a>
                            <a href="seavia_destiny.php">Seavia Destiny</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">Destinations</a>
                    <div class="dropdown-content">
                        <div class="dropdown-group">
                            <h4>Places to Explore</h4>
                            <a href="bahamascruise.php">The Bahamas</a>
                            <a href="#">Caribbean</a>
                            <a href="#">Europe</a>
                            <a href="#">Alaska</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a href="plancruise.php" class="nav-link">Plan a Cruise</a></li>
                <li class="nav-item"><a href="alreadybooked.php" class="nav-link">My Bookings</a></li>
                <li class="nav-item"><a href="contact.php" class="nav-link">Help</a></li>
            </ul>
        </div>

        <div class="auth-container">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="userdashboard.php" class="auth-btn">Account</a>
                <a href="logout.php" class="auth-btn" style="background: transparent; border: 1px solid var(--white);">Logout</a>
            <?php else: ?>
                <a href="login.php" class="auth-btn">Sign In</a>
                <a href="register.php" class="auth-btn">Register</a>
            <?php endif; ?>
            <a href="cart.php" class="cart-link">🛒 Cart</a>
        </div>
    </nav>
</header>

<div class="booking-path">
    <a href="viewstaterooms.php" class="back-link">❮ Find a Cruise</a>
    <h2 class="itinerary-title">7-Night Bahamian Cruise from Galveston</h2>
    <p>June 12 - 19, 2026</p>
</div>

<div class="container">
    <aside class="sidebar">
        <div class="stateroom-label">
            <h3>🛏 Staterooms: <?php echo $display_rooms; ?></h3>
            <p><?php echo $display_adults; ?> Adults, <?php echo $display_children; ?> Children</p>
            <a href="viewstaterooms.php" style="font-size: 12px; color: var(--accent-teal); text-decoration:none;">Change Party Size</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="tabs-header">
            <?php 
            $categories = ['Inside', 'Oceanview', 'Verandah', 'Concierge'];
            foreach($categories as $index => $cat): ?>
                <div class="tab-item <?php echo ($index == 0) ? 'active' : ''; ?>" onclick="showCategory('<?php echo strtolower($cat); ?>', this)">
                    <h4><?php echo $cat; ?></h4>
                </div>
            <?php endforeach; ?>
        </div>

        <?php foreach($categories as $index => $cat): 
            $cat_id = strtolower($cat);
            $rooms = getRoomsByCategory($conn, $cat);
        ?>
        <section id="<?php echo $cat_id; ?>" class="stateroom-section <?php echo ($index == 0) ? 'active' : ''; ?>">
            <div class="section-intro">
                <h2><?php echo $cat; ?> Accommodations</h2>
                <p>Enjoy luxury and comfort in our signature <?php echo $cat; ?> rooms.</p>
            </div>

            <?php if (mysqli_num_rows($rooms) > 0): ?>
                <?php while($room = mysqli_fetch_assoc($rooms)): ?>
                <div class="room-card">
                    <div class="room-img" style="background-image: url('<?php echo $room['image']; ?>');"></div>
                    <div class="room-details">
                        <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                        <div class="room-meta">
                            <span>Sleeps <?php echo $room['sleeps']; ?></span> | <span><?php echo $room['size']; ?> sq ft</span>
                        </div>
                        <p style="font-size: 14px; color:#666;"><?php echo htmlspecialchars($room['description']); ?></p>
                    </div>
                    <div class="price-box">
                        <p class="price-php">₱<?php echo number_format($room['price'], 2); ?></p>
                        <a href="select.php?id=<?php echo $room['id']; ?>" class="btn-select">SELECT</a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="unavailable">No rooms currently available in this category.</p>
            <?php endif; ?>
        </section>
        <?php endforeach; ?>
    </main>
</div>

<footer>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="plancruise.php">Destinations</a>
        <a href="contact.php">Contact</a>
    </div>
    <p>© 2026 Seavia Cruise Line PH. All rights reserved.</p>
</footer>

<script>
    function showCategory(categoryId, element) {
        document.querySelectorAll('.stateroom-section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
        document.getElementById(categoryId).classList.add('active');
        element.classList.add('active');
    }
</script>

</body>
</html>