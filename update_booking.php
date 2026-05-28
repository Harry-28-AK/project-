<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    // Fetch user email
    $stmt = $conn->prepare("SELECT email FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($email);
    $stmt->fetch();
    $stmt->close();

    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $booking_id);

    if ($stmt->execute()) {
        echo "Booking status updated successfully!";

        // Gmail SMTP details
        $to = $email;
        $subject = "Booking Status Update";
        $message = "Dear Customer,\n\nYour booking status has been updated to: $status.\n\nThank you!";
        
        // Email Headers
        $headers = "From: Globetrot Trails India <akashpal280803@gmail.com>\r\n";
        $headers .= "Reply-To: akashpal280803@gmail.com\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Send email
        if (mail($to, $subject, $message, $headers)) {
            echo " Email sent successfully!";
        } else {
            echo " Email could not be sent.";
        }
    } else {
        echo "Error updating booking status!";
    }

    $stmt->close();
}
$conn->close();
?>
