<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $sql = "SELECT id FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $token = bin2hex(random_bytes(32)); // Generate secure token
        $expires = date("Y-m-d H:i:s", strtotime("+30 minutes"));

        $stmt->bind_result($user_id);
        $stmt->fetch();

        // Store token in database
        $sql = "INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE token=?, expires_at=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $user_id, $token, $expires, $token, $expires);
        $stmt->execute();

        // Send email with reset link
        $reset_link = "http://localhost:8080/globetrot/reset_password.php?token=" . $token;
        $subject = "Password Reset Request";
        $message = "Click the link below to reset your password:\n" . $reset_link;
        mail($email, $subject, $message, "From: noreply@yourwebsite.com");

        echo "<script>alert('Password reset link sent to your email.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('No account found with that email.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap">
    <style>
        :root {
            --primary-color: #ffa500;
            --secondary-color: #000;
            --text-color: #000;
            --white: #fff;
            --border-color: #333;
            --shadow-color: rgba(0, 0, 0, 0.2);
        }
        * {
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            transition: all 0.3s ease-in-out;
        }
        body {
            background: var(--white);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .auth-container {
            background: var(--white);
            padding: 40px;
            width: 380px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px var(--shadow-color);
            text-align: center;
            border: 2px solid var(--border-color);
        }
        .auth-container h2 {
            font-size: 26px;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        .input-group {
            width: 100%;
            margin-bottom: 15px;
            position: relative;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 5px;
            font-size: 16px;
            outline: none;
            background: var(--white);
            color: var(--secondary-color);
            transition: border 0.3s ease-in-out;
        }
        .input-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0px 0px 5px var(--primary-color);
        }
        .auth-btn {
            background: var(--primary-color);
            color: var(--secondary-color);
            border: none;
            width: 100%;
            padding: 12px;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0px 4px 6px var(--shadow-color);
            font-weight: bold;
        }
        .auth-btn:hover {
            background: #d4a500;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2>Forgot Password</h2>
        <form method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="auth-btn">Send Reset Link</button>
        </form>
    </div>
</body>
</html>
