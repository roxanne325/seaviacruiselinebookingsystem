<?php 
session_start(); 

$cruise_name = "Boracay Island Cruise";
$departure_date = "March 15, 2026";
$departure_time = "6:00 AM - 2:00 PM";
$price_per_person = 3500;

$passengers = isset($_POST['passenger']) ? $_POST['passenger'] : [1];
$passenger_count = count($passengers);
$total_price = $price_per_person * $passenger_count;

// Store data in session to show on the confirmation page
$_SESSION['booking_data'] = [
    'cruise' => $cruise_name,
    'date' => $departure_date,
    'passengers' => $passenger_count,
    'id' => "SV-2026-" . rand(10000, 99999)
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | Seavia</title>
    <style>
        :root { 
            --navy: #0d2847; 
            --light-blue: #1e56a0; 
            --white: #ffffff;
            --overlay-gray: rgba(74, 74, 74, 0.9);
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { 
            background: #f4f7f9; 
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
        }

        .logo-section { display: flex; align-items: center; gap: 12px; }
        .logo-section img { width: 70px; height: auto; }
        .logo-text h1 { font-size: 20px; letter-spacing: 2px; margin: 0; }
        .logo-text span { font-size: 11px; opacity: 0.8; }

        .btn-back {
            background: var(--light-blue);
            color: white; padding: 6px 40px;
            border-radius: 20px; text-decoration: none;
            font-size: 13px; font-weight: bold;
            text-transform: uppercase;
        }

        .payment-container {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 40px;
            padding: 40px 8%;
            flex: 1;
            align-items: start;
        }

        /* --- LEFT SIDE --- */
        .summary-side { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .summary-side h3 { margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px; }

        .summary-card {
            background: var(--overlay-gray);
            border-radius: 30px;
            padding: 25px;
            color: white;
            text-align: left;
            width: 100%;
            max-width: 500px;
        }

        .summary-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            font-size: 14px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-weight: bold;
            margin-top: 15px;
        }

        .total-label { font-size: 18px; }
        .total-amount { font-size: 22px; }

        .tax-note {
            display: block;
            text-align: right;
            font-size: 11px;
            opacity: 0.7;
            margin-top: 2px;
        }

        /* --- RIGHT SIDE --- */
        .methods-panel {
            background: var(--overlay-gray);
            border-radius: 40px;
            padding: 40px;
            color: white;
        }

        .methods-panel h2 {
            text-align: center;
            text-transform: uppercase;
            margin-bottom: 30px;
            font-size: 22px;
        }

        .method-option {
            background: white;
            color: #333;
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            font-weight: 600;
        }

        .method-option img { height: 20px; margin-left: auto; }

        .card-details {
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .card-details input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: none;
        }

        .save-details-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin-top: 15px;
        }

        .save-details-label {
            font-size: 15px; 
            font-weight: 500;
            display: flex; 
            align-items: center; 
            gap: 12px; 
            cursor: pointer;
        }

        .save-details-label input { 
            width: 20px; 
            height: 20px; 
            margin: 0; 
        }

        .terms-text {
            font-size: 11px; 
            margin-top: 25px; 
            line-height: 1.6; 
            opacity: 0.9;
            text-align: center; 
        }

        .pay-now-btn {
            width: 100%;
            background: var(--light-blue);
            color: white;
            padding: 15px;
            border-radius: 30px;
            border: none;
            font-size: 20px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 4px;
            cursor: pointer;
            margin-top: 20px;
        }

        .secure-tag {
            text-align: center;
            font-size: 12px;
            margin-top: 10px;
            opacity: 0.8;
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
        <a href="javascript:history.back()" class="btn-back">BACK</a>
    </div>

    <div class="payment-container">
        <div class="summary-side">
            <h3>Booking Summary</h3>
            <div class="summary-card">
                <div class="summary-item">
                    <strong>Cruise Name: <?php echo $cruise_name; ?></strong>
                </div>
                <div class="summary-item">
                    <span>📅 Date: <?php echo $departure_date; ?> &</span><br>
                    <span>   Time:      <?php echo $departure_time; ?></span>
                </div>
                <div class="summary-item">
                    <span>👥 <?php echo $passenger_count; ?> adult (Age 0 - 99)</span>
                </div>
                <div class="summary-item" style="color: #6da9ff; cursor:pointer;" onclick="location.href='passengerdetails.php'">
                    ✎ Change no. of participants
                </div>
                <div class="summary-item" style="cursor:pointer;" onclick="confirmCancel()">
                    ✖ Cancel Booking
                </div>
                <div class="summary-item">
                    <span>✔️ Free cancellation until 9:00 AM on Feb 28</span>
                </div>
                <div class="summary-item">
                    <span>🎁 Enter promo or gift code</span>
                </div>
                <div class="total-row">
                    <span class="total-label">TOTAL</span>
                    <span class="total-amount">₱<?php echo number_format($total_price); ?></span>
                </div>
                <span class="tax-note">All taxes and fees included</span>
            </div>
        </div>

        <div class="methods-panel">
            <h2>Select a Payments Method</h2>
            
            <form action="confirm.php" method="POST" id="payForm">
                <label class="method-option">
                    <input type="radio" name="payment_method" value="card" checked onclick="toggleRequired(true)">
                    Debit or credit card
                    <img src="visalogo.jpg" alt="Visa">
                </label>

                <div class="card-details" id="cardInputs">
                    <p style="font-size: 13px; margin-bottom: 5px;">Card Number</p>
                    <input type="text" class="c-field" placeholder="0000 0000 0000 0000" required>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" class="c-field" placeholder="Expiry (MM/YY)" required>
                        <input type="text" class="c-field" placeholder="CVV" required>
                    </div>
                    <input type="text" class="c-field" placeholder="Name on card" required>
                    
                    <div class="save-details-container">
                        <label class="save-details-label">
                            <input type="checkbox" checked> Save your payment details
                        </label>
                    </div>
                </div>

                <label class="method-option">
                    <input type="radio" name="payment_method" value="gcash" onclick="toggleRequired(false)">
                    GCash / PayMaya
                    <img src="paymongologo.jpg" alt="PayMongo" style="height: 35px;">
                </label>

                <label class="method-option">
                    <input type="radio" name="payment_method" value="paypal" onclick="toggleRequired(false)">
                    PayPal
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal">
                </label>

                <p class="terms-text">
                    By continuing, you agree to GetYour Guide's general terms and conditions.
                </p>

                <button type="submit" class="pay-now-btn">PAY NOW</button>
                <p class="secure-tag">Payments are secure and encrypted.</p>
            </form>
        </div>
    </div>

    <script>
        function toggleRequired(isCard) {
            const fields = document.querySelectorAll('.c-field');
            fields.forEach(f => f.required = isCard);
            document.getElementById('cardInputs').style.opacity = isCard ? "1" : "0.5";
        }

        function confirmCancel() {
            if(confirm("Are you sure you want to cancel your booking?")) {
                window.location.href = "bookcruise.php";
            }
        }
    </script>
</body>
</html>