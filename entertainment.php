<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entertainment | Seavia Cruise Line</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --filter-bg: #2d3e50;
            --text-gray: #666;
            --border-light: #e0e0e0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background-color: #f4f7f9; color: #333; }

        /* --- HEADER --- */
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
        .dropdown-content a { color: var(--navy); text-decoration: none; font-size: 13px; padding: 6px 0; display: block; transition: 0.2s; }

        /* --- HERO & BREADCRUMB --- */
        .breadcrumb-container { background: linear-gradient(to bottom, #4facfe 0%, #3bc4e6 100%); padding: 15px 10% 5px; }
        .home-breadcrumb { display: inline-flex; align-items: center; color: white; text-decoration: none; font-size: 13px; font-weight: 600; }
        .home-breadcrumb i { margin-right: 5px; }

        .ent-hero { background: linear-gradient(to bottom, #3bc4e6 0%, #00f2fe 100%); padding: 10px 10% 40px; color: white; }
        .ent-hero h1 { font-size: 42px; margin-bottom: 5px; text-shadow: 1px 1px 4px rgba(0,0,0,0.1); }
        .ent-hero p { font-size: 18px; opacity: 0.9; font-weight: 600; }

        /* --- FILTERS --- */
        .filter-bar { background-color: var(--filter-bg); display: flex; padding: 15px 10%; gap: 2px; }
        .filter-item { flex: 1; color: white; border-right: 1px solid rgba(255,255,255,0.2); padding: 0 20px; }
        .filter-item:last-child { border-right: none; }
        .filter-item label { display: block; font-size: 12px; font-weight: bold; margin-bottom: 5px; }
        .filter-item select { background: transparent; color: white; border: none; font-size: 16px; width: 100%; cursor: pointer; outline: none; }
        .filter-item select option { color: #333; }

        /* --- RESULTS --- */
        .results-info { padding: 20px 10%; display: flex; justify-content: space-between; align-items: center; background: white; border-bottom: 1px solid var(--border-light); }
        .results-count { font-weight: bold; color: var(--navy); }
        .sort-by select { padding: 5px 10px; border-radius: 4px; border: 1px solid #ccc; }

        /* --- CONTENT LIST --- */
        .ent-list { padding: 0 10%; background: white; min-height: 400px; }
        .ent-card { display: flex; padding: 25px 0; border-bottom: 1px solid var(--border-light); text-decoration: none; color: inherit; transition: 0.2s; align-items: center; }
        .ent-card:hover { background: #f9f9f9; }
        .ent-card:hover h3 { color: var(--light-blue); }

        .ent-img { width: 220px; height: 130px; object-fit: cover; border-radius: 4px; margin-right: 25px; }
        .ent-info { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .ent-info h3 { font-size: 22px; color: #334; margin-bottom: 5px; }
        .ent-info .category { font-size: 12px; color: var(--text-gray); margin-bottom: 3px; font-weight: 600; text-transform: uppercase; }
        .ent-info .ships { font-size: 12px; color: var(--light-blue); font-style: italic; }
        .arrow-link { align-self: center; color: #ccc; font-size: 24px; padding-right: 10px; transition: 0.3s; }
        .ent-card:hover .arrow-link { transform: translateX(5px); color: var(--light-blue); }

        /* --- FOOTER --- */
        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; }
        .footer-links { margin-bottom: 25px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; transition: 0.3s; }
        .footer-links a:hover { opacity: 1; color: var(--light-blue); }
        footer p { font-size: 11px; opacity: 0.5; margin-top: 20px; text-transform: uppercase; letter-spacing: 1px; }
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

<div class="breadcrumb-container">
    <a href="index.php" class="home-breadcrumb">
        <i class="fa-solid fa-house"></i> Home
    </a>
</div>

<section class="ent-hero">
    <h1>Live Shows & Entertainment</h1>
    <p>Exciting musicals, deck parties, Character experiences and more</p>
</section>

<section class="filter-bar">
    <div class="filter-item">
        <label>Experience Type</label>
        <select><option>Live Shows & Entertainment</option></select>
    </div>
    <div class="filter-item">
        <label>Ships</label>
        <select><option>Any Ship</option><option>Seavia Adventure</option><option>Seavia Destiny</option></select>
    </div>
    <div class="filter-item">
        <label>Good For</label>
        <select><option>Any Age</option><option>Kids</option><option>Adults</option></select>
    </div>
</section>

<?php
// FETCH ALL ENTERTAINMENT FROM DATABASE
$query = "SELECT * FROM entertainment ORDER BY id DESC";
$result = mysqli_query($conn, $query);
$count = mysqli_num_rows($result);
?>

<div class="results-info">
    <div class="results-count"><?php echo $count; ?> Results Found</div>
    <div class="sort-by">
        <span>Sort By</span>
        <select><option>Newest First</option><option>A-Z</option></select>
    </div>
</div>

<section class="ent-list">
    <?php
    if($count > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            ?>
            <a href="#" class="ent-card">
                <img src="<?php echo $row['image_path']; ?>" class="ent-img" alt="<?php echo $row['title']; ?>">
                <div class="ent-info">
                    <p class="category"><?php echo $row['category']; ?></p>
                    <h3><?php echo $row['title']; ?></h3>
                    <p class="ships"><i class="fa-solid fa-ship" style="font-size: 10px; margin-right: 5px;"></i> <?php echo $row['ships']; ?></p>
                </div>
                <span class="arrow-link">›</span>
            </a>
            <?php
        }
    } else {
        echo "<div style='padding: 50px; text-align: center; color: #999;'><h3>No entertainment shows found.</h3><p>Please check back later!</p></div>";
    }
    ?>
</section>

<footer>
    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="plancruise.php">Destinations</a>
        <a href="contact.php">Contact</a>
    </div>
    <p>© 2026 Seavia Cruise Line PH. All rights reserved.</p>
</footer>

</body>
</html>