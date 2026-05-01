<?php 
session_start(); 

// Pre-filling logic from session data
$fullname = isset($_SESSION['user_fullname']) ? $_SESSION['user_fullname'] : "Roxanne Mae Gabayan";
$email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : "roxannemaegabayan50@gmail.com";
$phone = isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : "09266646609";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Details | Seavia</title>
    <style>
        :root { 
            --navy: #0d2847; 
            --light-blue: #1e56a0; 
            --white: #ffffff;
            --overlay-gray: rgba(50, 50, 50, 0.75);
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { 
            background: url('picture4.jpg') no-repeat center center fixed; 
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- CONSISTENT HEADER --- */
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

        /* --- FORM LAYOUT --- */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Changed to flex-start for scrolling long forms */
            padding: 40px 20px;
        }

        .form-panel {
            background: var(--overlay-gray);
            width: 100%;
            max-width: 800px;
            border-radius: 50px;
            padding: 40px 60px;
            color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .passenger-block {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .passenger-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .passenger-header h2 {
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .p-number {
            font-size: 18px;
            font-weight: bold;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 10px;
        }

        .sub-text {
            font-size: 13px;
            margin-bottom: 30px;
            opacity: 0.8;
            text-align: center;
        }

        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 16px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 25px;
            border-radius: 15px;
            border: none;
            outline: none;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            background: white;
        }

        /* --- BUTTONS --- */
        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 10px;
        }

        .btn-action {
            background: var(--light-blue);
            color: white;
            padding: 12px;
            border-radius: 25px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            text-align: center;
        }

        .btn-action:hover { background: #154585; }
        
        .remove-btn {
            background: #ff4d4d;
            font-size: 12px;
            padding: 5px 10px;
            margin-top: -10px;
            margin-bottom: 10px;
            border-radius: 10px;
            width: fit-content;
            cursor: pointer;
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
        <a href="cruisedetails.php" class="btn-back">BACK</a>
    </div>

    <div class="main-container">
        <div class="form-panel">
            <p class="sub-text">Your information has been pre-filled from your registration; please verify it for accuracy.</p>

            <form action="payment.php" method="POST" id="passengerForm">
                <div id="passengerContainer">
                    <div class="passenger-block">
                        <div class="passenger-header">
                            <h2>Passenger Details</h2>
                            <div class="p-number">PASSENGER 1</div>
                        </div>
                        
                        <div class="input-group">
                            <label>Full Name:</label>
                            <input type="text" name="passenger[1][fullname]" value="<?php echo htmlspecialchars($fullname); ?>" required>
                        </div>

                        <div class="input-group">
                            <label>Email Address:</label>
                            <input type="email" name="passenger[1][email]" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>

                        <div class="input-group">
                            <label>Contact Number:</label>
                            <input type="text" name="passenger[1][phone]" value="<?php echo htmlspecialchars($phone); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="button" class="btn-action" onclick="addPassenger()">ADD ANOTHER PASSENGER</button>
                    <button type="submit" class="btn-action">CONTINUE TO PAYMENT</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let passengerCount = 1;

        function addPassenger() {
            passengerCount++;
            const container = document.getElementById('passengerContainer');
            
            const newPassenger = document.createElement('div');
            newPassenger.classList.add('passenger-block');
            newPassenger.id = `passenger_${passengerCount}`;
            
            newPassenger.innerHTML = `
                <div class="passenger-header">
                    <h2>Passenger Details</h2>
                    <div class="p-number">PASSENGER ${passengerCount}</div>
                </div>
                <div class="remove-btn" onclick="removePassenger(${passengerCount})">✕ Remove Passenger</div>
                <div class="input-group">
                    <label>Full Name:</label>
                    <input type="text" name="passenger[${passengerCount}][fullname]" placeholder="Enter Full Name" required>
                </div>
                <div class="input-group">
                    <label>Email Address:</label>
                    <input type="email" name="passenger[${passengerCount}][email]" placeholder="Enter Email Address" required>
                </div>
                <div class="input-group">
                    <label>Contact Number:</label>
                    <input type="text" name="passenger[${passengerCount}][phone]" placeholder="Enter Contact Number" required>
                </div>
            `;
            
            container.appendChild(newPassenger);
            window.scrollTo(0, document.body.scrollHeight);
        }

        function removePassenger(id) {
            const element = document.getElementById(`passenger_${id}`);
            element.remove();
            // Optional: You could re-index the numbers here if you want them to stay perfect.
        }
    </script>

</body>
</html>