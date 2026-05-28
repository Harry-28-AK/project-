<?php
session_start();
include 'db_connect.php'; 

if (!$conn) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if token exists in URL
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid or missing token.");
}

$token = $_GET['token'];

// Validate token in database
$sql = "SELECT user_id, expires_at FROM password_resets WHERE token=? LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}

$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($user_id, $expires_at);

if ($stmt->num_rows === 0) {
    die("Invalid token or token not found.");
}

$stmt->fetch();
$stmt->close();

// Check if token expired
if (strtotime($expires_at) < time()) {
    die("Token has expired. Request a new reset link.");
}

// If form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($new_password !== $confirm_password) {
        $error = "Passwords do not match. Try again.";
    } else {
        // Hash new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password in users table
        $update_sql = "UPDATE users SET password=? WHERE id=?";
        $stmt = $conn->prepare($update_sql);
        if (!$stmt) {
            die("Update query failed: " . $conn->error);
        }

        $stmt->bind_param("si", $hashed_password, $user_id);
        $stmt->execute();
        $stmt->close();

        // Delete used token
        $delete_sql = "DELETE FROM password_resets WHERE user_id=?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Password reset successful! You can now log in.'); window.location.href='login.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap">
    <style>
        /* Root Variables */
        :root {
            --primary-color: #ffa500;
            --secondary-color: #000;
            --text-color: #000;
            --white: #fff;
            --border-color: #333;
            --shadow-color: rgba(0, 0, 0, 0.2);
            --error-bg: #ffdddd;
            --error-text: #d8000c;
        }

        /* General Styles */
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

        /* Form Container */
        .auth-container {
            background: var(--white);
            padding: 40px;
            width: 380px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px var(--shadow-color);
            text-align: center;
            border: 2px solid var(--border-color);
        }

        /* Heading */
        .auth-container h2 {
            font-size: 26px;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        /* Input Fields */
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

        /* Buttons */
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

        /* Links */
        .auth-toggle, .forgot-password {
            display: block;
            margin-top: 10px;
            font-size: 14px;
            color: var(--secondary-color);
            font-weight: bold;
        }

        .auth-toggle:hover, .forgot-password:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        /* Error Messages */
        .alert {
            background: var(--error-bg);
            color: var(--error-text);
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 14px;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .auth-container {
                width: 90%;
                padding: 30px;
            }

            .input-group input {
                font-size: 14px;
                padding: 10px;
            }

            .auth-btn {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2>Reset Your Password</h2>
        <?php if (isset($error)): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="input-group">
                <input type="password" name="password" placeholder="New Password" required>
            </div>
            <div class="input-group">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="auth-btn">Reset Password</button>
        </form>
    </div>
</body>
</html>
