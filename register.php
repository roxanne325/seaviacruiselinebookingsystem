<?php
$conn = mysqli_connect("localhost", "root", "", "cruise_db");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Automatically assign admin role if using the specific domain
    $role = (strpos($email, '@seavia.admin') !== false) ? 'admin' : 'user';

    $sql = "INSERT INTO users (full_name, email, mobile, password, role) VALUES ('$name', '$email', '$mobile', '$pass', '$role')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Account Created!'); window.location='login.php';</script>";
    } else { 
        echo "Error: " . mysqli_error($conn); 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Seavia</title>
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
            min-height: 100vh; 
            width: 100vw;
            overflow-x: hidden;
        }

        .overlay-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 50px 50px; 
            border-radius: 60px; 
            width: 550px; 
            text-align: center; 
            color: white;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            margin: 40px 0;
        }

        .overlay-card h3 { 
            font-size: 32px; 
            margin-bottom: 8px; 
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .overlay-card p { 
            font-size: 14px; 
            color: #fff; 
            margin-bottom: 35px; 
            opacity: 0.9;
        }

        .input-group { text-align: left; margin-bottom: 18px; }
        .input-group label { 
            display: block; 
            font-size: 13px; 
            margin-bottom: 8px; 
            margin-left: 20px; 
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 14px 25px;
            border-radius: 40px;
            border: none;
            outline: none;
            font-size: 14px;
            background: white;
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
            cursor: pointer;
            text-transform: uppercase;
            margin-top: 15px;
            letter-spacing: 1px;
            font-size: 15px;
            transition: 0.3s;
        }
        .btn-primary:hover { background: #153a63; }

        .login-footer {
            margin-top: 30px; 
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
        <h3>Register</h3>
        <p>Create an account to start your journey</p>
        
        <form method="POST">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="Enter your full name" required>
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" placeholder="Enter contact number" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
            <button type="submit" class="btn-primary">CREATE ACCOUNT</button>
        </form>

        <div class="login-footer">
            <span>Already have an account?</span> 
            <a href="login.php" class="action-link">LOGIN HERE</a>
        </div>
    </div>
</body>
</html>