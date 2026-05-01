<?php
session_start();

/**
 * 1. CAPTURE PASSENGER DATA
 * We grab the name and email from the form and lock them into the Session.
 * This prevents the "Valued Guest" issue on success.php.
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['passenger'])) {
    $passengers = $_POST['passenger'];
    
    // Using Passenger 1 as the primary contact
    $_SESSION['customer_name'] = $passengers[1]['fullname'] ?? 'Guest';
    $_SESSION['customer_email'] = $passengers[1]['email'] ?? '';
}

/**
 * 2. VALIDATE BOOKING DATA
 */
if (!isset($_SESSION['final_price_php'])) {
    die("Error: No booking information found. Please go back to the itinerary page.");
}

$total_amount = $_SESSION['final_price_php'];
$_SESSION['total_amount'] = $total_amount; 

$amount_in_cents = (int)round($total_amount * 100); 
$customer_name = $_SESSION['customer_name'] ?? 'Guest';
$customer_email = $_SESSION['customer_email'] ?? '';
$description = $_SESSION['selected_room_name'] ?? 'Seavia Cruise Booking';

// YOUR TEST SECRET KEY
$apiKey = 'YOUR_PAYMONGO_SECRET_KEY'; 

/**
 * 3. PAYMONGO PAYLOAD
 * Added 'billing' and 'customer_email' so the PayMongo UI shows the correct info.
 */
$payload = json_encode([
    'data' => [
        'attributes' => [
            'show_description' => true,
            'description' => $description,
            'line_items' => [
                [
                    'amount' => $amount_in_cents,
                    'currency' => 'PHP',
                    'description' => 'Full payment for Seavia Cruise Itinerary',
                    'name' => 'Cruise Reservation',
                    'quantity' => 1
                ]
            ],
            'payment_method_types' => ['gcash', 'paymaya', 'card'],
            'customer_email' => $customer_email,
            'billing' => [
                'name' => $customer_name,
                'email' => $customer_email
            ],
            'send_email_receipt' => true, 
            'success_url' => 'http://localhost/seavia_cruise/success.php'
        ]
    ]
]);

/**
 * 4. EXECUTE API CALL
 */
$ch = curl_init('https://api.paymongo.com/v1/checkout_sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode($apiKey)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$data = json_decode($response, true);
curl_close($ch);

/**
 * 5. REDIRECT TO CHECKOUT
 */
if ($httpCode === 200 && isset($data['data']['attributes']['checkout_url'])) {
    header("Location: " . $data['data']['attributes']['checkout_url']);
    exit();
} else {
    echo "<h2>Checkout Error</h2>";
    echo "Something went wrong with the payment connection.<br>";
    if (isset($data['errors'])) {
        echo "Details: " . htmlspecialchars($data['errors'][0]['detail']);
    } else {
        echo "HTTP Code: " . $httpCode;
    }
}
?>