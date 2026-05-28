<?php
session_start();
include 'db_connect.php'; // Database connection script

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to book a trip!'); window.location.href='login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_SESSION['user_name'];
    $email = $_SESSION['user_email'];
    $phone = trim($_POST['phone']);
    $destination = trim($_POST['destination']);
    $guests = (int)$_POST['guests'];
    $arrival_date = $_POST['arrival_date'];
    $leaving_date = $_POST['leaving_date'];
    $total_cost = (int)$_POST['total_cost'];
    $payment_id = $_POST['payment_id'];

    if (empty($payment_id)) {
        echo "<script>alert('Payment failed. Please try again.'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, destination, guests, arrival_date, leaving_date, total_cost, payment_id, status) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')");
    $stmt->bind_param("ssssissis", $name, $email, $phone, $destination, $guests, $arrival_date, $leaving_date, $total_cost, $payment_id);

    if ($stmt->execute()) {
        echo "<script>alert('Booking successful! Payment ID: $payment_id'); window.location.href='view_bookings.php';</script>";
    } else {
        echo "<script>alert('Booking failed! Please try again.'); window.history.back();</script>";
    }

    $stmt->close();
}
$conn->close();
?>
