<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

date_default_timezone_set('Asia/Manila'); 

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit_cruise'])) {
    $ship = mysqli_real_escape_string($conn, $_POST['ship']);
    $destination = mysqli_real_escape_string($conn, $_POST['destination']);
    $inside = $_POST['inside'];
    $oceanview = $_POST['oceanview'];
    $verandah = $_POST['verandah'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    
    $image = $_FILES['image']['name'];
    $target = "images/" . basename($image);

    $query = "INSERT INTO cruises (ship, destination, inside, oceanview, verandah, price, status, image) 
              VALUES ('$ship', '$destination', '$inside', '$oceanview', '$verandah', '$price', '$status', '$image')";

    if(mysqli_query($conn, $query)) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            header("Location: inventory.php?success=added");
        } else {
            header("Location: inventory.php?msg=upload_failed");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Cruise | Seavia Admin</title>
    <style>
        :root { --navy: #0d2847; --light-blue: #1e56a0; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding: 40px; }
        .form-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 650px; }
        h2 { color: var(--navy); border-left: 5px solid var(--light-blue); padding-left: 15px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; color: #555; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none; transition: 0.3s; }
        input:focus { border-color: var(--light-blue); }
        .row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; }
        .btn-submit { background: var(--light-blue); color: white; border: none; padding: 15px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 20px; font-size: 16px; }
        .btn-submit:hover { background: var(--navy); }
        .cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Cruise to Inventory</h2>
    <p style="font-size: 13px; color: #666; margin-bottom: 20px;">Fill in the details to list a new destination on the Seavia website.</p>
    
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Ship Name (e.g., Seavia Majestic)</label>
            <input type="text" name="ship" placeholder="Enter ship name" required>
        </div>

        <div class="form-group">
            <label>Destination (e.g., Singapore to Tokyo)</label>
            <input type="text" name="destination" placeholder="Enter route" required>
        </div>

        <div class="form-group">
            <label>Destination Image (Displays on User Homepage)</label>
            <input type="file" name="image" accept="image/*" required>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Inside Rooms</label>
                <input type="number" name="inside" value="0">
            </div>
            <div class="form-group">
                <label>Oceanview</label>
                <input type="number" name="oceanview" value="0">
            </div>
            <div class="form-group">
                <label>Verandah</label>
                <input type="number" name="verandah" value="0">
            </div>
        </div>

        <div class="form-group">
            <label>Base Price (PHP)</label>
            <input type="number" name="price" placeholder="45000" required>
        </div>

        <div class="form-group">
            <label>Initial Status</label>
            <select name="status">
                <option value="Active">Active (Visible to Users)</option>
                <option value="Sold Out">Sold Out (Hidden from Booking)</option>
            </select>
        </div>

        <button type="submit" name="submit_cruise" class="btn-submit">PUBLISH CRUISE</button>
        <a href="inventory.php" class="cancel">Back to Inventory</a>
    </form>
</div>

</body>
</html>