<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

// Security Check: Only admins can delete
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if ID is provided
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Delete the cruise from the database
    $delete_query = "DELETE FROM cruises WHERE id = '$id'";
    
    if(mysqli_query($conn, $delete_query)) {
        // Redirect back with a success message
        header("Location: inventory.php?msg=deleted");
    } else {
        // Redirect back with an error message
        header("Location: inventory.php?msg=error");
    }
} else {
    header("Location: inventory.php");
}
?>