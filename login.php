<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    $sql = "SELECT id, name, email, password FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $name, $db_email, $hashed_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $db_email;
            echo "<script>alert('Login successful!'); window.location.href='index.php';</script>";
            exit();
        } else {
            $error = "❌ Incorrect password!";
        }
    } else {
        $error = "❌ No account found with this email!";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Secure Portal</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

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
        <h2>Login</h2>
        
        <?php if (!empty($error)) echo "<p class='alert'>$error</p>"; ?>
        
        <form action="" method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Enter Email" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>
            <button type="submit" class="auth-btn">Login</button>
        </form>

        <a href="signup.php" class="auth-toggle">Don't have an account? Sign up</a>
        <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
    </div>

</body>
</html>
