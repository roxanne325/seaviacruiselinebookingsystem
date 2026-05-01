<?php
session_start();

// Get the booking data from the session. 
// We use '??' to provide default values if the session keys are missing to prevent PHP Warnings.
$data = $_SESSION['booking_data'] ?? [
    'id' => 'SV-2026-00000',
    'name' => 'GUEST USER',
    'cruise' => 'Not Selected',
    'date' => 'Pending',
    'type' => 'GENERAL'
];

// Ensure specific keys exist even if booking_data exists but is incomplete
$name = $data['name'] ?? 'GUEST USER';
$type = $data['type'] ?? 'GENERAL';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket | Seavia Cruise Line</title>
    <style>
        :root {
            --navy: #0d2847;
            --light-blue: #1e56a0;
            --ticket-gradient: linear-gradient(135deg, #7ee8fa 0%, #1e56a0 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            background-color: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .page-container {
            background-color: var(--navy);
            width: 100%;
            max-width: 800px;
            border-radius: 50px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }

        .ticket-header {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            color: white;
        }
        .ticket-header img { width: 80px; }
        .logo-text h1 { font-size: 24px; letter-spacing: 2px; line-height: 1; }
        .logo-text p { font-size: 12px; opacity: 0.8; text-align: left; }

        .e-ticket-card {
            background: var(--ticket-gradient);
            border-radius: 30px;
            padding: 40px;
            color: white;
            text-align: left;
            position: relative;
            margin-bottom: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .e-ticket-card h2 {
            text-align: center;
            font-size: 32px;
            letter-spacing: 5px;
            margin-bottom: 25px;
            font-weight: 800;
        }

        .ticket-body {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .qr-code img {
            width: 150px;
            height: 150px;
            background: white;
            padding: 10px;
            border-radius: 10px;
        }

        .passenger-info { flex: 1; }
        .booking-id { font-size: 14px; opacity: 0.9; margin-bottom: 5px; font-weight: bold; }
        .passenger-name { font-size: 28px; font-weight: 800; text-transform: uppercase; line-height: 1.2; }
        .passenger-type { font-size: 14px; opacity: 0.8; margin-bottom: 20px; }

        .cruise-details-title { 
            font-size: 14px; 
            font-weight: bold; 
            margin-top: 15px; 
            border-top: 1px solid rgba(255,255,255,0.3);
            padding-top: 15px;
            letter-spacing: 1px;
        }

        .detail-item { font-size: 14px; margin-top: 8px; display: flex; align-items: center; gap: 10px; }
        .status-confirmed { color: #00ff00; font-weight: bold; }

        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 400px;
            margin: 0 auto;
        }

        .btn {
            padding: 15px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 14px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            text-align: center;
        }

        .btn-download { background: var(--light-blue); color: white; }
        .btn-home { background: #2a4b7c; color: white; }
        .btn:hover { opacity: 0.9; transform: translateY(-2px); }

        @media print {
            body { background: white; padding: 0; }
            .btn-group { display: none; }
            .page-container { box-shadow: none; border: none; background-color: var(--navy) !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="page-container">
        <div class="ticket-header">
            <img src="logo.png" alt="Seavia Logo">
            <div class="logo-text">
                <h1>SEAVIA</h1>
                <p>Cruise Line PH</p>
            </div>
        </div>

        <div class="e-ticket-card" id="printableTicket">
            <h2>E-TICKET</h2>
            
            <div class="ticket-body">
                <div class="qr-code">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?php echo $data['id']; ?>" alt="QR Code">
                </div>

                <div class="passenger-info">
                    <div class="booking-id">Booking ID: #<?php echo $data['id']; ?></div>
                    <div class="passenger-name"><?php echo $name; ?></div>
                    <div class="passenger-type"><?php echo $type; ?></div>

                    <div class="cruise-details-title">CRUISE DETAILS</div>
                    <div class="detail-item">⛵ DESTINATION: <?php echo $data['cruise']; ?></div>
                    <div class="detail-item">📅 DEPARTURE: <?php echo $data['date']; ?></div>
                    <div class="detail-item">💳 PAYMENT STATUS: <span class="status-confirmed">Confirmed</span></div>
                </div>
            </div>
        </div>

        <div class="btn-group">
            <button onclick="window.print()" class="btn btn-download">DOWNLOAD E-TICKET</button>
            <a href="userdashboard.php" class="btn btn-home">RETURN TO HOME</a>
        </div>
    </div>

</body>
</html>