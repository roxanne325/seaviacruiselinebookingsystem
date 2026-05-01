<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Security Check
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Initialize $data as an empty array to prevent "null" errors in the HTML
$data = [
    'ship' => '', 
    'destination' => '', 
    'inside' => 0, 
    'oceanview' => 0, 
    'verandah' => 0, 
    'price' => 0, 
    'status' => 'Active'
];

// Get the specific cruise data
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $get_cruise = mysqli_query($conn, "SELECT * FROM cruises WHERE id = '$id'");
    
    // Only overwrite $data if a record was actually found
    if(mysqli_num_rows($get_cruise) > 0) {
        $data = mysqli_fetch_assoc($get_cruise);
    } else {
        // Optional: Redirect back if ID doesn't exist in database
        // header("Location: inventory.php?error=notfound");
    }
}

// Handle the Update
if(isset($_POST['update_cruise'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']); // Ensure we have the ID for the WHERE clause
    $ship = mysqli_real_escape_string($conn, $_POST['ship']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $inside = $_POST['inside'];
    $oceanview = $_POST['oceanview'];
    $verandah = $_POST['verandah'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $update_query = "UPDATE cruises SET 
                    ship='$ship', destination='$destination', inside='$inside', 
                    oceanview='$oceanview', verandah='$verandah', price='$price', 
                    status='$status' WHERE id='$id'";
    
    if(mysqli_query($conn, $update_query)) {
        header("Location: inventory.php?msg=updated");
        exit();
    }
}
?>