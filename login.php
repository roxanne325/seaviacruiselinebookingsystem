<?php
session_start(); 
$conn = mysqli_connect("localhost", "root", "", "cruise_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name']; 
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admindashboard.php");
                exit();
            } else {
                header("Location: userdashboard.php");
                exit();
            }
        } else { 
            echo "<script>alert('Wrong Password');</script>"; 
        }
    } else { 
        echo "<script>alert('User not found');</script>"; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Seavia</title>
    <style>
        :root {
            --navy: #0d2847;
            --glass-bg: rgba(80, 80, 80, 0.65); 
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: url('picture1.png') no-repeat center center fixed;
            background-size: cover;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            width: 100vw;
            overflow: hidden;
        }

        .overlay-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 60px 50px; 
            border-radius: 60px; 
            width: 550px; 
            text-align: center; 
            color: white;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }

        .overlay-card h3 { 
            font-size: 32px; 
            margin-bottom: 8px; 
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .overlay-card p { 
            font-size: 14px; 
            color: #fff; 
            margin-bottom: 40px; 
            opacity: 0.9;
        }

        .input-group { text-align: left; margin-bottom: 25px; }
        
        .input-group label { 
            display: block; 
            font-size: 13px; 
            margin-bottom: 10px; 
            margin-left: 20px; 
            font-weight: 600;
        }
        
        input {
            width: 100%; 
            padding: 16px 25px; 
            border-radius: 40px;
            border: none; 
            background: white;
            outline: none; 
            font-size: 15px;
            color: #333;
        }

        .btn-primary {
            width: 100%; 
            padding: 16px; 
            border-radius: 40px; 
            border: none;
            background: var(--navy); 
            color: white; 
            font-weight: bold; 
            font-size: 15px;
            cursor: pointer; 
            text-transform: uppercase; 
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-primary:hover { background: #153a63; }

        .register-footer {
            margin-top: 40px; 
            font-size: 14px;
        }

        .action-link {
            background: var(--navy); 
            padding: 10px 25px; 
            border-radius: 30px;
            text-decoration: none; 
            color: white; 
            font-weight: bold;
            margin-left: 10px;
            display: inline-block;
            transition: 0.3s;
        }
        .action-link:hover { background: #153a63; }
    </style>
</head>
<body>
    <div class="overlay-card">
        <h3>Welcome Back</h3>
        <p>Sign in to manage your cruise bookings</p>
        
        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn-primary">Sign In</button>
        </form>

        <div class="register-footer">
            <span>New to Seavia?</span> 
            <a href="register.php" class="action-link">REGISTER HERE</a>
        </div>
    </div>
</body>
</html>