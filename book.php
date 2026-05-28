<?php
session_start();
include 'db_connect.php'; // Database connection script

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to book a trip!'); window.location.href='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch session and form data
    $name = $_SESSION['user_name'];
    $email = $_SESSION['user_email'];
    $phone = trim($_POST['phone']);
    $destination = trim($_POST['destination']);
    $guests = (int)$_POST['guests'];
    $arrival_date = $_POST['arrival_date'];
    $leaving_date = $_POST['leaving_date'];

    // Package prices
    $prices = [
        "Mumbai" => 5000,
        "Goa" => 7000,
        "Jammu and Kashmir" => 10000,
        "Assam" => 8500,
        "Pondicherry" => 6000,
        "Kerala" => 9000
    ];

    // Validate form inputs
    if (empty($phone) || empty($destination) || empty($guests) || empty($arrival_date) || empty($leaving_date)) {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit();
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('Enter a valid 10-digit phone number!'); window.history.back();</script>";
        exit();
    } elseif ($guests < 2) {
        echo "<script>alert('Number of guests must be 2 or more!'); window.history.back();</script>";
        exit();
    } elseif ($arrival_date >= $leaving_date) {
        echo "<script>alert('Leaving date must be after the arrival date!'); window.history.back();</script>";
        exit();
    }

    // Calculate total cost
    $package_amount = $prices[$destination] ?? 0;
    $total_cost = $package_amount * $guests;

    // Insert booking into the database
    $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, destination, guests, arrival_date, leaving_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("ssssiss", $name, $email, $phone, $destination, $guests, $arrival_date, $leaving_date);

    if ($stmt->execute()) {
        // Display confirmation on screen
        echo "<h1>Booking Successful!</h1>";
        echo "<p>Thank you, $name for choosing Globetrot Trails India as your Travel Guide . Your booking details are as follows:</p>";
        echo "<ul>
                <li>Destination: $destination</li>
                <li>Guests: $guests</li>
                <li>Arrival Date: $arrival_date</li>
                <li>Leaving Date: $leaving_date</li>
                <li>Total Cost: ₹$total_cost</li>
              </ul>";

        // Send confirmation email using SMTP
        $to = $email;
        $subject = 'Your Booking Confirmation';
        $message = "
            <html>
            <head>
            <title>Booking Confirmation</title>
            </head>
            <body>
            <h1>Booking Confirmation</h1>
            <p>Dear $name,</p>
            <p>Thank you for booking with us. Here are your details:</p>
            <ul>
                <li><b>Destination:</b> $destination</li>
                <li><b>Guests:</b> $guests</li>
                <li><b>Arrival Date:</b> $arrival_date</li>
                <li><b>Leaving Date:</b> $leaving_date</li>
                <li><b>Total Cost:</b> ₹$total_cost</li>
            </ul>
            <p>We look forward to serving you!</p>
            </body>
            </html>
        ";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: akashpal280803@gmail.com" . "\r\n"; // Replace with your email

        // Attempt to send the email
        if (mail($to, $subject, $message, $headers)) {
            echo "<script>alert('Booking successful! Confirmation email sent to $email.'); window.location.href='view_bookings.php';</script>";
        } else {
            echo "<script>alert('Booking successful, but confirmation email could not be sent.'); window.location.href='view_bookings.php';</script>";
        }
    } else {
        echo "<script>alert('Booking failed! Database error.'); window.history.back();</script>";
    }

    $stmt->close();
}
$conn->close();
?>
