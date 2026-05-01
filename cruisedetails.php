<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cruise Details | Seavia</title>
    <style>
        :root { 
            --navy: #0d2847; 
            --light-blue: #1e56a0; 
            --white: #ffffff;
            --overlay-gray: rgba(74, 74, 74, 0.85);
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { 
            background: url('picture4.jpg') no-repeat center center fixed; 
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            background-color: var(--navy);
            padding: 10px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            z-index: 10;
        }

        .logo-section { display: flex; align-items: center; gap: 12px; }
        .logo-section img { width: 70px; height: auto; }
        .logo-text h1 { font-size: 20px; letter-spacing: 2px; line-height: 1; margin: 0; }
        .logo-text span { font-size: 11px; opacity: 0.8; }

        .btn-back {
            background: var(--light-blue);
            color: white; padding: 6px 40px;
            border-radius: 20px; text-decoration: none;
            font-size: 13px; font-weight: bold;
            text-transform: uppercase;
        }

        .details-container {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 40px 8%;
            gap: 50px;
        }

        .description-side {
            flex: 1.2;
            color: white;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
        }

        .description-side h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-align: center;
        }

        .description-side p {
            font-size: 20px;
            line-height: 1.6;
            font-weight: 600;
            text-align: justify;
            letter-spacing: 1px;
        }

        .info-panel {
            flex: 0.8;
            background: var(--overlay-gray);
            border-radius: 40px;
            padding: 40px;
            color: var(--navy);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 15px 25px;
        }

        .info-card h4 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .info-card p, .info-card li {
            font-size: 15px;
            color: #333;
            list-style: none;
            font-weight: 600;
        }

        .info-card ul {
            margin-left: 15px;
        }

        .info-card li::before {
            content: "• ";
            color: var(--navy);
        }

        .btn-book {
            background: var(--light-blue);
            color: white;
            text-align: center;
            padding: 15px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 900;
            font-size: 20px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .availability-tag {
            color: white;
            font-size: 14px;
            text-align: center;
            font-weight: bold;
            margin-top: 5px;
        }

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

        <a href="bookcruise.php" class="btn-back">BACK</a>
    </div>

    <div class="details-container">
        <div class="description-side">
            <h1>BORACAY ISLAND CRUISE</h1>
            <p>
                Boracay Island Cruise offers a relaxing and scenic journey from Manila to one of the Philippines' most beautiful islands. Enjoy cool sea breezes, stunning ocean views, and a comfortable travel experience from start to finish. This cruise is perfect for families, friends, or solo travelers who want a stress-free alternative to a crowded airport. With cozy seating, quality meals, and friendly staff, the journey itself becomes part of the vacation. Choose Boracay Island Cruise and let your island adventure begin the moment you step on board.
            </p>
        </div>

        <div class="info-panel">
            <div class="info-card">
                <h4>ROUTE:</h4>
                <p style="color: var(--navy); font-weight: bold; margin-left: 20px;">Manila - Boracay</p>
            </div>

            <div class="info-card">
                <h4>SCHEDULE:</h4>
                <ul>
                    <li style="color: var(--navy);">Departure Date: <b>March 15, 2026</b></li>
                    <li style="color: var(--navy);">Departure Time: <b>6:00 AM</b></li>
                    <li style="color: var(--navy);">Arrival Time: <b>2:00 PM</b></li>
                </ul>
            </div>

            <div class="info-card">
                <h4>SHIP DETAILS:</h4>
                <ul>
                    <li style="color: var(--navy);">Ship Name: <b>SeaVia Voyager</b></li>
                    <li style="color: var(--navy);">Ship Type: <b>Luxury Passenger Cruise</b></li>
                    <li style="color: var(--navy);">Seating: <b>Air-conditioned cabins and open deck seating</b></li>
                    <li style="color: var(--navy);">Capacity: <b>100 passengers</b></li>
                </ul>
            </div>

            <div class="info-card">
                <h4>AMENITIES:</h4>
                <ul>
                    <li style="color: var(--navy);">Comfortable reclining seats</li>
                    <li style="color: var(--navy);">Free meals and refreshments</li>
                    <li style="color: var(--navy);">Clean restrooms</li>
                    <li style="color: var(--navy);">Onboard Wi-Fi</li>
                    <li style="color: var(--navy);">Safety equipment and trained crew</li>
                    <li style="color: var(--navy);">Open viewing deck for sea views</li>
                </ul>
            </div>

            <a href="passengerdetails.php" class="btn-book">BOOK THIS CRUISE</a>
            <p class="availability-tag">Limited spot available. Secure your spot today!</p>
        </div>
    </div>

</body>
</html>