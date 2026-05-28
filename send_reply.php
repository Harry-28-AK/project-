<?php
session_start();
include 'db_connect.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $query_id = $_POST['query_id'];
    $reply_message = mysqli_real_escape_string($conn, $_POST['reply_message']);

    // Update the database with the reply
    $sql = "UPDATE contact_queries SET admin_reply = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $reply_message, $query_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Send email to user
        $subject = "Reply to Your Query from Admin";
        $message = "Hello,\n\nThank you for contacting us. Below is the reply to your query:\n\n$reply_message\n\nBest Regards,\nAdmin Team";
        $headers = "From: akashpal280803@gmail.com\r\n";
        
        if (mail($email, $subject, $message, $headers)) {
            echo "<script>alert('Reply sent successfully!'); window.location.href='admin_queries.php';</script>";
        } else {
            echo "<script>alert('Failed to send email.'); window.location.href='admin_queries.php';</script>";
        }
    } else {
        echo "<script>alert('Failed to update the database.'); window.location.href='admin_queries.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
