<?php
include 'db_connect.php';

$error = ""; // Initialize error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Signup successful! Please login.'); window.location.href='login.php';</script>";
        exit();
    } else {
        $error = "Email already exists!";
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
    <title>Signup</title>
    <style>
 @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');
    /* Root Variables */
:root {
    --primary-color: #ffcc00; /* Green for signup button */
    --primary-hover: #ffcc15;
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

/* Signup Form */
.signup-container {
    background: var(--white);
    padding: 40px;
    width: 380px;
    border-radius: 12px;
    box-shadow: 0px 4px 12px var(--shadow-color);
    text-align: center;
    border: 2px solid var(--border-color);
}

/* Heading */
.signup-container h2 {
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

/* Button Styling */
.signup-btn {
    background: var(--primary-color);
    color: var(--white);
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

.signup-btn:hover {
    background: var(--primary-hover);
    transform: scale(1.05);
}

/* Error Message */
.alert {
    background: var(--error-bg);
    color: var(--error-text);
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-size: 14px;
    text-align: center;
}

/* Responsive Design */
@media (max-width: 480px) {
    .signup-container {
        width: 90%;
        padding: 30px;
    }

    .input-group input {
        font-size: 14px;
        padding: 10px;
    }

    .signup-btn {
        font-size: 16px;
    }
}

    </style>
</head>
<body>

<div class="signup-container">
    <h2>Signup</h2>
    
    <?php if (!empty($error)) echo "<p class='alert'>$error</p>"; ?>

    <form action="" method="POST">
        <div class="input-group">
            <input type="text" name="name" placeholder="Enter Full Name" required>
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="signup-btn">Signup</button>
    </form>
    
    <p>Already have an account? <a href="login.php" class="auth-toggle">Login</a></p>
</div>

    </div>

</body>
</html>
