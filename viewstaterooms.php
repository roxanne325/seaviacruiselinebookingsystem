<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch current occupancy for Seavia Adventure (assuming ID 1 for this example)
$ship_id = 1; 
$ship_query = mysqli_query($conn, "SELECT current_passengers, capacity FROM ships WHERE id = $ship_id");
$ship_data = mysqli_fetch_assoc($ship_query);

$current_pax = $ship_data['current_passengers'];
$max_cap = $ship_data['capacity'];
$is_full = ($current_pax >= $max_cap);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Travel Party | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-dark: rgba(9, 29, 54, 0.85);
            --dropdown-bg: #ffffff;
            --btn-blue: #2358a6; 
            --action-cyan: #00a4bd; 
            --border-gray: #e1e8ed;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f7f9; overflow-x: hidden; color: #333; }

        /* --- NAVIGATION --- */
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

        /* --- CONTENT --- */
        .content-wrapper { padding: 40px 10%; max-width: 1200px; margin: 0 auto; min-height: 70vh; }
        .breadcrumb { margin-bottom: 20px; color: var(--action-cyan); cursor: pointer; font-weight: 600; text-decoration: none; display: block; font-size: 14px; }
        .page-header h2 { font-size: 24px; color: var(--navy); margin-bottom: 5px; font-weight: 800; }
        .page-header p { color: #666; margin-bottom: 30px; font-size: 14px; }

        .stateroom-card { background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); position: relative; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .card-header h3 { font-size: 20px; color: var(--navy); font-weight: 700; text-transform: uppercase; }
        
        .guest-counters { display: flex; gap: 50px; }
        .counter-item { display: flex; flex-direction: column; gap: 10px; }
        .counter-label { font-size: 14px; font-weight: 700; color: var(--navy); }
        
        .controls { display: flex; align-items: center; gap: 15px; }
        .btn-cnt { width: 32px; height: 32px; border: 1px solid var(--action-cyan); background: white; color: var(--action-cyan); border-radius: 4px; cursor: pointer; font-size: 20px; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .btn-cnt:hover { background: #f0fbfc; }
        .count-val { font-size: 20px; font-weight: 600; min-width: 20px; text-align: center; }

        .accessible-option { margin-top: 25px; display: flex; align-items: center; gap: 10px; color: #555; font-size: 14px; font-weight: 600; }
        .accessible-option input { width: 18px; height: 18px; cursor: pointer; }
        
        .remove-room { color: #ff4d4d; background: none; border: none; cursor: pointer; font-size: 12px; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; }

        .action-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 30px; }
        .btn-add { background: none; border: none; color: var(--action-cyan); font-weight: 800; font-size: 15px; cursor: pointer; display: flex; align-items: center; gap: 10px; text-transform: uppercase; }
        .btn-add .plus-icon { border: 2px solid var(--action-cyan); border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; }
        
        .btn-confirm { 
            background: var(--btn-blue); 
            color: white; 
            border: none; 
            padding: 15px 45px; 
            border-radius: 30px; 
            font-weight: 700; 
            cursor: pointer; 
            font-size: 15px; 
            transition: 0.3s;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(35, 88, 166, 0.2);
        }
        .btn-confirm:hover {
            background: #1a4685;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(35, 88, 166, 0.3);
        }
        .btn-confirm:disabled { background: #ccc; cursor: not-allowed; transform: none; box-shadow: none; }

        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; margin-top: 50px; }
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

<div class="content-wrapper">
    <a href="junedates.php" class="breadcrumb">❮ Find a Cruise</a>
    
    <div class="page-header">
        <h2>7-Night Bahamian Cruise from Galveston</h2>
        <p>June 12 - 19, 2026 | Ship: Seavia Adventure</p>
        <h3 style="color: var(--navy); margin-bottom: 20px; font-weight: 800; text-transform: uppercase;">Confirm Travel Party</h3>
    </div>

    <?php if($is_full): ?>
        <div style="background: #ffebee; color: #c62828; padding: 20px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border: 1px solid #ef9a9a;">
            ⚠️ This ship is currently at full capacity. New bookings are unavailable.
        </div>
    <?php endif; ?>

    <form id="stateroomForm" action="confirmtravelparty.php" method="POST">
        <input type="hidden" name="ship_id" value="1">
        
        <div id="stateroomContainer">
            <div class="stateroom-card" data-room-index="1">
                <div class="card-header">
                    <h3>Stateroom 1</h3>
                </div>
                
                <div class="guest-counters">
                    <div class="counter-item">
                        <span class="counter-label">Adults:</span>
                        <div class="controls">
                            <button type="button" class="btn-cnt" onclick="updateCount(this, -1)">−</button>
                            <span class="count-val">2</span>
                            <input type="hidden" name="room[1][adults]" class="pax-input" value="2">
                            <button type="button" class="btn-cnt" onclick="updateCount(this, 1)">+</button>
                        </div>
                    </div>
                    <div class="counter-item">
                        <span class="counter-label">Children:</span>
                        <div class="controls">
                            <button type="button" class="btn-cnt" onclick="updateCount(this, -1)">−</button>
                            <span class="count-val">0</span>
                            <input type="hidden" name="room[1][children]" class="pax-input" value="0">
                            <button type="button" class="btn-cnt" onclick="updateCount(this, 1)">+</button>
                        </div>
                    </div>
                </div>

                <div class="accessible-option">
                    <input type="checkbox" name="room[1][accessible]">
                    <label>Accessible Room ♿</label>
                </div>
            </div>
        </div>

        <div class="action-footer">
            <button type="button" class="btn-add" onclick="addStateroom()" <?php echo $is_full ? 'disabled' : ''; ?>>
                <span class="plus-icon">+</span> Add Another Stateroom
            </button>
            <button type="submit" class="btn-confirm" <?php echo $is_full ? 'disabled' : ''; ?>>
                <?php echo $is_full ? 'UNAVAILABLE' : 'Confirm Travel Party'; ?>
            </button>
        </div>
    </form>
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
    let roomCount = 1;

    function updateCount(btn, delta) {
        const controls = btn.parentElement;
        const display = controls.querySelector('.count-val');
        const input = controls.querySelector('input');
        let current = parseInt(display.innerText);
        
        let newValue = current + delta;
        if (newValue < 0) newValue = 0;
        if (newValue > 5) newValue = 5;

        display.innerText = newValue;
        input.value = newValue;
    }

    function addStateroom() {
        roomCount++;
        const container = document.getElementById('stateroomContainer');
        const newRoom = document.createElement('div');
        newRoom.className = 'stateroom-card';
        newRoom.innerHTML = `
            <div class="card-header">
                <h3>Stateroom ${roomCount}</h3>
                <button type="button" class="remove-room" onclick="this.parentElement.parentElement.remove()">Remove Room</button>
            </div>
            <div class="guest-counters">
                <div class="counter-item">
                    <span class="counter-label">Adults:</span>
                    <div class="controls">
                        <button type="button" class="btn-cnt" onclick="updateCount(this, -1)">−</button>
                        <span class="count-val">2</span>
                        <input type="hidden" name="room[${roomCount}][adults]" class="pax-input" value="2">
                        <button type="button" class="btn-cnt" onclick="updateCount(this, 1)">+</button>
                    </div>
                </div>
                <div class="counter-item">
                    <span class="counter-label">Children:</span>
                    <div class="controls">
                        <button type="button" class="btn-cnt" onclick="updateCount(this, -1)">−</button>
                        <span class="count-val">0</span>
                        <input type="hidden" name="room[${roomCount}][children]" class="pax-input" value="0">
                        <button type="button" class="btn-cnt" onclick="updateCount(this, 1)">+</button>
                    </div>
                </div>
            </div>
            <div class="accessible-option">
                <input type="checkbox" name="room[${roomCount}][accessible]">
                <label>Accessible Room ♿</label>
            </div>
        `;
        container.appendChild(newRoom);
    }
</script>
</body>
</html>