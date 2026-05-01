<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seavia Cruise Line | Search Results</title>
    <style>
        :root {
            --navy: #091d36; 
            --light-blue: #1e56a0;
            --white: #ffffff;
            --btn-blue: #2358a6; 
            --action-cyan: #00a3c1;
            --light-gray: #f4f7f9;
            --border-gray: #ddd;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--light-gray); overflow-x: hidden; color: #333; }

        /* --- HEADER (UNTOUCHED) --- */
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
        .auth-btn { background-color: var(--btn-blue); color: var(--white) !important; padding: 8px 18px !important; border-radius: 20px; font-size: 11px !important; font-weight: 700 !important; text-decoration: none; text-transform: uppercase; }
        .cart-link { color: var(--white); text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; display: flex; align-items: center; gap: 5px; }

        /* --- HERO & SEARCH SYSTEM --- */
        .hero { height: 45vh; position: relative; display: flex; flex-direction: column; justify-content: center; align-items: center; background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('hero_bg.jpg') center/cover; }
        .hero h2 { color: white; z-index: 2; font-size: 32px; font-weight: 400; margin-bottom: 25px; align-self: flex-start; width: 90%; max-width: 1100px; margin-left: auto; margin-right: auto; }

        .search-wrapper { position: relative; width: 90%; max-width: 1100px; z-index: 10; }
        .find-cruise-bar { background: white; display: flex; border-radius: 4px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); overflow: visible; height: 75px; }
        
        .search-field { flex: 1; padding: 12px 20px; border-right: 1px solid var(--border-gray); cursor: pointer; display: flex; flex-direction: column; justify-content: center; }
        .search-field:hover { background: #fcfcfc; }
        .search-field label { color: var(--action-cyan); font-size: 12px; font-weight: bold; margin-bottom: 2px; }
        .search-field span { font-size: 13px; color: #333; }

        .btn-view-dates { background: var(--action-cyan); color: white; border: none; padding: 0 25px; font-weight: bold; cursor: pointer; font-size: 14px; border-radius: 0 4px 4px 0; }

        /* Interactive Panels */
        .filter-panel { 
            position: absolute; top: 80px; left: 0; width: 100%; background: white; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); display: none; padding: 30px; 
            border-radius: 4px; z-index: 100; text-align: left;
        }
        .filter-panel.active { display: block; }
        .panel-title { font-size: 16px; color: var(--navy); margin-bottom: 20px; font-weight: 500; }
        .clear-filters { float: right; color: var(--action-cyan); text-decoration: none; font-size: 13px; }

        /* Grid layouts for Destinations/Ports */
        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; margin-top: 15px; }
        .grid-item { text-align: center; cursor: pointer; padding: 10px; border: 1px solid transparent; transition: 0.2s; }
        .grid-item:hover { border-color: var(--action-cyan); background: #f0fbff; }
        .grid-item img { width: 100%; height: 90px; object-fit: cover; border-radius: 4px; margin-bottom: 8px; }
        .grid-item p { font-size: 12px; color: var(--action-cyan); font-weight: 600; }

        /* Date Selectors */
        .year-section { display: flex; gap: 40px; margin-top: 10px; }
        .month-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 10px; }
        .month-btn { padding: 12px; background: #f0f2f5; border: none; font-size: 12px; cursor: pointer; border-radius: 2px; }
        .month-btn:hover { background: #e2e6ea; }

        /* Guest Selectors */
        .guest-controls { display: flex; gap: 40px; align-items: center; margin-top: 20px; }
        .counter-group { display: flex; align-items: center; gap: 15px; }
        .counter-btn { width: 30px; height: 30px; border: 1px solid var(--action-cyan); background: white; color: var(--action-cyan); cursor: pointer; border-radius: 4px; font-size: 18px; }
        .counter-val { font-weight: bold; width: 20px; text-align: center; }

        /* More Filters layout */
        .filter-section { margin-bottom: 25px; }
        .filter-section h5 { font-size: 13px; margin-bottom: 15px; color: #555; }
        .checkbox-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .checkbox-item { display: flex; align-items: center; gap: 10px; font-size: 13px; cursor: pointer; color: var(--action-cyan); }

        /* --- FOOTER (UNTOUCHED) --- */
        footer { background: var(--navy); color: white; padding: 60px 10% 40px; text-align: center; margin-top: 50px; }
        .footer-links { margin-bottom: 25px; display: flex; justify-content: center; gap: 30px; }
        .footer-links a { color: white; text-decoration: none; font-size: 12px; font-weight: 600; text-transform: uppercase; opacity: 0.8; }
        footer p { font-size: 11px; opacity: 0.5; margin-top: 20px; text-transform: uppercase; }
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

<section class="hero">
    <h2>Find a Cruise</h2>
    <div class="search-wrapper">
        <div class="find-cruise-bar">
            <div class="search-field" onclick="togglePanel('panel-dates')">
                <label>Leaving</label>
                <span id="txt-leaving">Any Date</span>
            </div>
            <div class="search-field" onclick="togglePanel('panel-dest')">
                <label>Sailing to</label>
                <span id="txt-sailing">Any Destination</span>
            </div>
            <div class="search-field" onclick="togglePanel('panel-ports')">
                <label>Departing from</label>
                <span id="txt-departing">Any Port</span>
            </div>
            <div class="search-field" onclick="togglePanel('panel-guests')">
                <label>Guests</label>
                <span id="txt-guests">2 Guests</span>
            </div>
            <div class="search-field" style="flex:0.5; border-right:none;" onclick="togglePanel('panel-filters')">
                <label style="color:#555;">More Filters</label>
                <span>Filters</span>
            </div>
            <button class="btn-view-dates">VIEW DATES</button>
        </div>

        <div id="panel-dates" class="filter-panel">
            <a href="#" class="clear-filters">Clear Filters</a>
            <p class="panel-title">When would you like to sail?</p>
            <div class="year-section">
                <div style="flex:1;">
                    <p style="font-weight:bold; font-size:14px;">2026</p>
                    <div class="month-grid">
                        <button class="month-btn">Apr</button><button class="month-btn">May</button>
                        <button class="month-btn">Jun</button><button class="month-btn">Jul</button>
                        <button class="month-btn">Aug</button><button class="month-btn">Sep</button>
                        <button class="month-btn">Oct</button><button class="month-btn">Nov</button>
                        <button class="month-btn">Dec</button>
                    </div>
                </div>
                <div style="flex:1;">
                    <p style="font-weight:bold; font-size:14px;">2027</p>
                    <div class="month-grid">
                        <button class="month-btn">Jan</button><button class="month-btn">Feb</button>
                        <button class="month-btn">Mar</button><button class="month-btn">Apr</button>
                        <button class="month-btn">May</button><button class="month-btn">Jun</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="panel-dest" class="filter-panel">
            <a href="#" class="clear-filters">Clear Filters</a>
            <p class="panel-title">Where would you like to sail?</p>
            <div class="grid-container">
                <div class="grid-item"><img src="alaska.jpg"><p>Alaska Cruises</p></div>
                <div class="grid-item"><img src="bahamas.jpg"><p>Bahamas Cruises</p></div>
                <div class="grid-item"><img src="caribbean.jpg"><p>Caribbean Cruises</p></div>
                <div class="grid-item"><img src="europe.jpg"><p>Europe Cruises</p></div>
                <div class="grid-item"><img src="mexico.jpg"><p>Mexico Cruises</p></div>
                <div class="grid-item"><img src="singapore.jpg"><p>Singapore Cruises</p></div>
            </div>
        </div>

        <div id="panel-ports" class="filter-panel">
            <a href="#" class="clear-filters">Clear Filters</a>
            <p class="panel-title">Where would you like to depart from?</p>
            <div class="grid-container">
                <div class="grid-item"><img src="barcelona.jpg"><p>Barcelona, Spain</p></div>
                <div class="grid-item"><img src="fort_lauderdale.jpg"><p>Fort Lauderdale, Florida</p></div>
                <div class="grid-item"><img src="galveston.jpg"><p>Galveston, Texas</p></div>
                <div class="grid-item"><img src="san_diego.jpg"><p>San Diego, California</p></div>
                <div class="grid-item"><img src="singapore_port.jpg"><p>Singapore</p></div>
                <div class="grid-item"><img src="vancouver.jpg"><p>Vancouver, Canada</p></div>
            </div>
        </div>

        <div id="panel-guests" class="filter-panel">
            <p class="panel-title">Who's sailing?</p>
            <p style="font-size:14px; font-weight:bold; margin-bottom:10px;">Stateroom 1</p>
            <div class="guest-controls">
                <div class="counter-group">
                    <span style="font-size:13px;">Adults:</span>
                    <button class="counter-btn" onclick="updateGuest('adults', -1)">-</button>
                    <span id="count-adults" class="counter-val">2</span>
                    <button class="counter-btn" onclick="updateGuest('adults', 1)">+</button>
                </div>
                <div class="counter-group">
                    <span style="font-size:13px;">Children:</span>
                    <button class="counter-btn" onclick="updateGuest('children', -1)">-</button>
                    <span id="count-children" class="counter-val">0</span>
                    <button class="counter-btn" onclick="updateGuest('children', 1)">+</button>
                </div>
            </div>
        </div>

        <div id="panel-filters" class="filter-panel">
            <a href="#" class="clear-filters">Clear Filters</a>
            <div class="filter-section">
                <h5>Would you like to experience a Themed or Holiday cruise?</h5>
                <div class="checkbox-grid">
                    <label class="checkbox-item"><input type="checkbox"> Marvel Days at Sea</label>
                    <label class="checkbox-item"><input type="checkbox"> Halloween on the High Seas</label>
                    <label class="checkbox-item"><input type="checkbox"> Very Merrytime</label>
                    <label class="checkbox-item"><input type="checkbox"> Pixar Days at Sea</label>
                </div>
            </div>
            <div class="filter-section">
                <h5>How many nights?</h5>
                <div class="checkbox-grid">
                    <label class="checkbox-item"><input type="checkbox"> 1 to 3</label>
                    <label class="checkbox-item"><input type="checkbox"> 4</label>
                    <label class="checkbox-item"><input type="checkbox"> 5 to 6</label>
                    <label class="checkbox-item"><input type="checkbox"> 7</label>
                </div>
            </div>
        </div>
    </div>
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

<script>
    function togglePanel(panelId) {
        const panels = document.querySelectorAll('.filter-panel');
        panels.forEach(p => {
            if(p.id === panelId) {
                p.classList.toggle('active');
            } else {
                p.classList.remove('active');
            }
        });
    }

    let adults = 2;
    let children = 0;

    function updateGuest(type, val) {
        if(type === 'adults') {
            adults = Math.max(1, adults + val);
            document.getElementById('count-adults').innerText = adults;
        } else {
            children = Math.max(0, children + val);
            document.getElementById('count-children').innerText = children;
        }
        document.getElementById('txt-guests').innerText = (adults + children) + " Guests";
    }

    // Close panels when clicking outside
    window.onclick = function(event) {
        if (!event.target.closest('.search-wrapper')) {
            document.querySelectorAll('.filter-panel').forEach(p => p.classList.remove('active'));
        }
    }
</script>

</body>
</html>