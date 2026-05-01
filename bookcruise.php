<?php 
session_start(); 
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Cruises | Seavia</title>
    <style>
        :root { 
            --navy: #0d2847; 
            --light-blue: #1e56a0; 
            --white: #ffffff;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--white); }

        .top-bar {
            background-color: var(--navy);
            padding: 10px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .logo-section { display: flex; align-items: center; gap: 12px; }
        .logo-section img { width: 70px; height: auto; }
        .logo-text h1 { font-size: 20px; letter-spacing: 2px; line-height: 1; margin: 0; }
        .logo-text span { font-size: 11px; opacity: 0.8; }

        .search-container { flex: 1; max-width: 500px; margin: 0 40px; position: relative; }
        .search-container input {
            width: 100%;
            padding: 8px 40px 8px 20px;
            border-radius: 20px;
            border: none;
            outline: none;
            font-size: 14px;
        }
        .search-icon {
            position: absolute; right: 15px; top: 50%;
            transform: translateY(-50%); color: #666; font-size: 18px;
        }

        .btn-logout {
            background: var(--light-blue);
            color: white; padding: 6px 30px;
            border-radius: 20px; text-decoration: none;
            font-size: 13px; font-weight: bold;
            text-transform: uppercase;
        }

        .nav-bar {
            background: white;
            display: flex;
            justify-content: center;
            gap: 40px;
            padding: 15px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .nav-bar a {
            text-decoration: none;
            color: var(--navy);
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            padding: 8px 25px;
            transition: 0.3s;
        }
        .nav-bar a.active {
            background-color: var(--light-blue);
            color: white;
            border-radius: 20px;
        }

        .container { padding: 40px 8%; text-align: center; }
        .container h1 { font-size: 32px; margin-bottom: 40px; color: #000; }

        .cruise-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 30px; 
        }
        
        .cruise-card { 
            position: relative; 
            height: 400px; 
            border-radius: 15px; 
            overflow: hidden; 
            background-color: #333;
            background-size: cover; 
            background-position: center; 
            border: 8px solid #f4f4f4;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .overlay {
            position: absolute; inset: 0; background: rgba(0,0,0,0.4);
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            color: white; padding: 20px; text-align: center;
        }
        .overlay h3 { font-size: 22px; margin-bottom: 10px; text-transform: uppercase; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        .overlay p { font-size: 15px; margin: 4px 0; text-shadow: 1px 1px 3px rgba(0,0,0,0.5); }
        
        .btn-action { 
            margin-top: 20px; background: var(--light-blue); color: white; 
            padding: 12px 35px; border-radius: 25px; text-decoration: none; 
            font-weight: bold; font-size: 13px; transition: 0.3s;
            border: 2px solid var(--light-blue);
        }
        .btn-action:hover { background: white; color: var(--light-blue); border: 2px solid white; }

        footer { background: var(--navy); color: white; text-align: center; padding: 30px; font-size: 12px; }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="logo-section">
            <img src="logo.png" alt="Seavia Logo">
            <div class="logo-text">
                <h1>SEAVIA</h1>
                <span>Cruise Line PH</span>
            </div>
        </div>

        <div class="search-container">
            <input type="text" placeholder="Search cruise, destination...">
            <span class="search-icon">🔍</span>
        </div>

        <a href="logout.php" class="btn-logout">LOGOUT</a>
    </div>

    <nav class="nav-bar">
        <a href="userdashboard.php">HOME</a>
        <a href="bookcruise.php" class="active">BOOK CRUISE</a>
        <a href="about.php">ABOUT US</a>
        <a href="contact.php">CONTACT US</a>
        <a href="mybookings.php">MY BOOKINGS</a>
    </nav>

    <div class="container">
        <h1>AVAILABLE CRUISES</h1>
        <div class="cruise-grid">
            
            <?php
            $query = "SELECT * FROM cruises WHERE status = 'Available'";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $bgImage = 'picture4.jpg';
                    ?>
                    <div class="cruise-card" style="background-image: url('<?php echo $bgImage; ?>')"> 
                        <div class="overlay">
                            <h3><?php echo htmlspecialchars($row['ship_name']); ?></h3>
                            <p><b>Route:</b> <?php echo htmlspecialchars($row['route']); ?></p>
                            
                            <?php if(!empty($row['departure_date'])): ?>
                                <p><b>Departure:</b> <?php echo date("d M Y", strtotime($row['departure_date'])); ?></p>
                            <?php endif; ?>
                            
                            <p><b>Limit:</b> <?php echo $row['passenger_limit']; ?> Passengers</p>
                            <p><b>Price:</b> ₱<?php echo number_format($row['price'], 2); ?></p>
                            
                            <a href="cruisedetails.php?id=<?php echo $row['id']; ?>" class="btn-action">VIEW DETAILS</a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='grid-column: 1/-1; padding: 50px; font-size: 18px; color: #666;'>No cruises currently available. Please check back later!</p>";
            }
            ?>

        </div>
    </div>

    <footer>
        <p>TERMS & CONDITIONS &nbsp;&nbsp;&nbsp;&nbsp; PRIVACY POLICY</p>
        <p style="margin-top: 10px; opacity: 0.7;">@2026 SeaVia Cruise Booking System. All rights reserved.</p>
    </footer>

</body>
</html>