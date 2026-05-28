<?php
        session_start();
        include 'db_connect.php';

        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
            echo "<script>alert('You must log in first!'); window.location.href='login.php';</script>";
            exit();
        }?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="styles.css">
<STYLE>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

/* Root Variables */
:root {
    --primary-color: #333; /* Dark Gray */
    --secondary-color: #fff; /* White */
    --highlight-color: #ffa500; /* Orange */
    --text-color: #fff; /* White */
    --table-text-color: #000; /* Black */
    --shadow-color: rgba(0, 0, 0, 0.5);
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
    background: var(--secondary-color);
    color: var(--text-color);
}

/* Navbar */
header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: var(--primary-color);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 9%;
    box-shadow: 0 4px 8px var(--shadow-color);
}

header .logo {
    font-size: 2.5rem;
    font-weight: bolder;
    color: var(--text-color);
    text-transform: uppercase;
}

header .logo span {
    color: var(--highlight-color);
}

header .navbar {
    display: flex;
    align-items: center;
}

header .navbar a {
    color: var(--text-color);
    font-size: 1.8rem;
    margin: 0 1rem;
    transition: color 0.3s;
}

header .navbar a:hover {
    color: var(--highlight-color);
}

header .auth-links {
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 1.8rem;
}

header .auth-links a {
    color: var(--text-color);
    background: var(--highlight-color);
    padding: 8px 15px;
    border-radius: 5px;
    font-weight: 600;
    transition: background 0.3s;
}

header .auth-links a:hover {
    background: rgba(255, 165, 0, 0.7);
}

header .logout-btn {
    background: #d9534f;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 1.6rem;
    font-weight: bold;
    transition: background 0.3s;
}

header .logout-btn:hover {
    background: #c9302c;
}

/* Bookings Table */
.bookings {
    max-width: 85%;
    margin: 120px auto 60px auto; /* Shifted down to avoid navbar overlap */
    text-align: center;
    padding: 20px;
}

.bookings h1 {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 30px;
    color: var(--highlight-color);
    position: relative;
}

.bookings h1::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: var(--highlight-color);
    margin: 10px auto;
    border-radius: 2px;
}

.bookings table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: var(--secondary-color);
    box-shadow: 0 4px 12px var(--shadow-color);
    border-radius: 10px;
    border: 2px solid var(--highlight-color);
    color: var(--table-text-color);
    animation: fadeIn 0.8s ease-in-out;
}

.bookings table th, 
.bookings table td {
    padding: 12px;
    border: 1px solid var(--highlight-color);
    text-align: center;
    font-size: 1.2rem;
    font-weight: bold;
    white-space: nowrap;
    color: var(--table-text-color);
}

.bookings table th {
    background: var(--highlight-color);
    color: var(--secondary-color);
    text-transform: uppercase;
    font-size: 1.3rem;
}

.bookings table tr:nth-child(even) {
    background: rgba(255, 165, 0, 0.2);
}

.bookings table tr:hover {
    background: rgba(255, 165, 0, 0.4);
    transition: background 0.3s ease-in-out;
}

.bookings table td:nth-child(2) { /* Email Column */
    font-size: 0.9rem; /* Smaller font for email */
    text-transform: lowercase;
    color: var(--table-text-color);
    font-weight: normal;
}

.no-bookings {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--highlight-color);
    padding: 20px;
    animation: fadeIn 0.8s ease-in-out;
}

/* Status Styling */
.status {
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
}

.status.pending {
    background: var(--highlight-color);
    color: var(--secondary-color);
}

.status.confirmed {
    background: #28a745;
    color: var(--secondary-color);
}

.status.cancelled {
    background: #dc3545;
    color: var(--secondary-color);
}

/* Responsive Design */
@media (max-width: 991px) {
    header {
        padding: 1.5rem 5%;
    }
    
    header .navbar {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--primary-color);
        padding: 1rem 2rem;
    }

    header

</STYLE>
</head>

<body>

<!-- header section starts -->


<header>
  <div id="menu-bar" class="fas fa-bars"></div>
  <a href="#" class="logo"><span>G</span>lobetrot <span>T</span>rails <span>I</span>ndia</a>
  
  <nav class="navbar">
    <a href="index.php">Home</a>
    <a href="index.php">book</a>
    <a href="index.php">packages</a>
    <a href="index.php">services</a>
    <a href="index.php">gallery</a>
    <a href="index.php">review</a>
    <a href="index.php">contact</a>
    <a href="view_bookings.php">View My Booking</a>
  </nav>

  
  <div class="auth-links">
<div class="auth-container">
    <?php
   
    if (isset($_SESSION['user_id'])) {
        echo '<p class="welcome-msg">Welcome, <span>' . htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') . '</span></p>';
        echo '<div class="auth-links"><a href="logout.php">Logout</a></div>';
    } else {
        echo '<div class="auth-links"><a href="login.php">Login</a><a href="signup.php">Signup</a></div>';
    }
    ?>
</div>

</div>

</header>
<!-- login form container -->

<div class="login-form-container">

  <i class="fas fa-times" id="form-close"></i>

  <form action="">
    <h3>login</h3>
    <input type="email" class="box" placeholder="enter your email">
    <input type="password" class="box" placeholder="enter your password">
    <input type="submit" value="login now" class="btn">
    <input type="checkbox" id="remember">
    <label for="remember">remember me</label>
    <p>forget password? <a href="#">click here</a></p>
    <p>don't have an account? <a href="#">register now</a></p>
  </form>
</div>


<section class="bookings">
    <h1>My Bookings</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Destination</th>
            <th>Guests</th>
            <th>Arrival</th>
            <th>Leaving</th>
            <th>Status</th>
        </tr>

        
<?php
        $user_email = $_SESSION['user_email']; 

        $sql = "SELECT * FROM bookings WHERE email = ? ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['name']}</td>
                    <td class='email'>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['destination']}</td>
                    <td>{$row['guests']}</td>
                    <td>{$row['arrival_date']}</td>
                    <td>{$row['leaving_date']}</td>
                    <td class='status {$row['status']}'>" . ucfirst($row['status']) . "</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8' class='no-bookings'>No bookings found</td></tr>";
        }
        $stmt->close();
        $conn->close();
        ?>
    </table>
</section>



</body>
</html>
