<?php
session_start();
date_default_timezone_set('Asia/Manila');

// 1. Security: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// 2. Get the specific booking ID from the URL
$booking_id = $_GET['id'] ?? 0;
$user_email = $_SESSION['customer_email'] ?? ($_SESSION['email'] ?? ''); 

// 3. Fetch specific booking data (ensuring it belongs to the logged-in user)
$query = "SELECT * FROM bookings WHERE id = '$booking_id' AND customer_email = '$user_email' LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Booking not found or access denied.");
}

// 4. Generate the QR Code using the database ID
$ticket_id = "SEAVIA-" . $row['id'];
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $ticket_id;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Boarding Pass | <?php echo $ticket_id; ?></title>
    <style>
        .ticket { border: 2px solid #091d36; padding: 30px; width: 400px; margin: 50px auto; text-align: center; font-family: sans-serif; border-radius: 10px; background: white; }
        .btn-print { background: #00a4bd; color: white; padding: 10px 20px; border: none; cursor: pointer; margin-top: 20px; text-decoration: none; display: inline-block; border-radius: 5px; }
        .btn-back { background: #091d36; color: white; padding: 10px 20px; border: none; cursor: pointer; margin-top: 20px; text-decoration: none; display: inline-block; margin-left: 10px; border-radius: 5px; }
        .price-tag { font-size: 20px; color: #27ae60; font-weight: bold; }
        .status-paid { color: #27ae60; font-weight: bold; text-transform: uppercase; }
        @media print { .btn-print, .btn-back { display: none; } body { background: white; } }
    </style>
</head>
<body style="background-color: #f4f7f9;">
    <div class="ticket">
        <h2 style="color: #091d36;">SEAVIA CRUISE LINE</h2>
        <p class="status-paid"><?php echo $row['payment_status']; ?></p>
        <hr>
        <h3>BOARDING PASS</h3>
        <p>Guest: <strong><?php echo htmlspecialchars($row['customer_name']); ?></strong></p>
        
        <img src="<?php echo $qr_url; ?>" alt="QR Code">
        
        <p>Reference: <br><small><?php echo htmlspecialchars($row['paymongo_checkout_id']); ?></small></p>
        <p class="price-tag">Paid: ₱<?php echo number_format($row['total_amount'], 2); ?></p>
        <p style="font-size: 12px; color: #666;">Booked on: <?php echo date('F j, Y', strtotime($row['booking_date'])); ?></p>
        
        <button class="btn-print" onclick="window.print()">Print Ticket</button>
        <a href="alreadybooked.php" class="btn-back">Go Back</a>
    </div>
</body>
</html>