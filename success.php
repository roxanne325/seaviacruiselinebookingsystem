<?php
session_start();
date_default_timezone_set('Asia/Manila');

// 1. Connect to your database
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// 2. Capture the exact values from the session
$customer_name  = $_SESSION['customer_name'] ?? "Valued Guest";
$customer_email = $_SESSION['customer_email'] ?? "guest@example.com";
$total_amount   = $_SESSION['total_amount'] ?? 0.00; // This will now have the value from total_php
$booking_date   = date('Y-m-d H:i:s');

// 3. Capture the Checkout ID (PayMongo usually appends this to the success URL)
$paymongo_id = $_GET['checkout_session_id'] ?? "MANUAL-" . rand(1000, 9999);

// 4. SAVE TO DATABASE
// We use the column names from your phpMyAdmin screenshot
$sql = "INSERT INTO bookings (customer_name, customer_email, total_amount, payment_status, paymongo_checkout_id, booking_date) 
        VALUES ('$customer_name', '$customer_email', '$total_amount', 'Paid', '$paymongo_id', '$booking_date')";

if(mysqli_query($conn, $sql)) {
    // Generate a Ticket ID for the QR code display only
    $ticket_id = "SEAVIA-" . rand(10000, 99999);
} else {
    die("Database Error: " . mysqli_error($conn));
}

$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $ticket_id;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmed</title>
    <style>
        .ticket { border: 2px solid #091d36; padding: 30px; width: 400px; margin: 50px auto; text-align: center; font-family: sans-serif; border-radius: 10px; }
        .btn-print { background: #00a4bd; color: white; padding: 10px 20px; border: none; cursor: pointer; margin-top: 20px; text-decoration: none; display: inline-block; }
        .btn-home { background: #091d36; color: white; padding: 10px 20px; border: none; cursor: pointer; margin-top: 20px; text-decoration: none; display: inline-block; margin-left: 10px; }
        .price-tag { font-size: 20px; color: #27ae60; font-weight: bold; }
        @media print { .btn-print, .btn-home { display: none; } }
    </style>
</head>
<body>
    <div class="ticket">
        <h2 style="color: #27ae60;">PAYMENT SUCCESSFUL</h2>
        <p>Thank you, <strong><?php echo $customer_name; ?></strong>!</p>
        <p class="price-tag">Amount Paid: ₱<?php echo number_format($total_amount, 2); ?></p>
        <hr>
        <h3>BOARDING PASS</h3>
        <img src="<?php echo $qr_url; ?>" alt="QR Code">
        <p>Reference: <?php echo $paymongo_id; ?></p>
        
        <button class="btn-print" onclick="window.print()">Print Ticket</button>
        <a href="index.php" class="btn-home">Return to Home</a>
    </div>
</body>
</html>