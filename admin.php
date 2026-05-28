<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<script>alert('Unauthorized Access!'); window.location.href='admin_login.php';</script>";
    exit();
}

// Fetch all bookings
$sql = "SELECT * FROM bookings ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Bookings</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function updateStatus(bookingId, newStatus) {
            if (confirm("Are you sure you want to change the booking status?")) {
                fetch('update_booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'booking_id=' + bookingId + '&status=' + newStatus
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    location.reload();
                });
            }
        }
    </script>
</head>
<body>

    <section class="admin-dashboard">
        <h1>Admin - Manage Bookings</h1>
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
                <th>Action</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['destination']}</td>
                        <td>{$row['guests']}</td>
                        <td>{$row['arrival_date']}</td>
                        <td>{$row['leaving_date']}</td>
                        <td><b>{$row['status']}</b></td>
                        <td>
                            <select onchange=\"updateStatus({$row['id']}, this.value)\">
                                <option value='Pending' " . ($row['status'] == 'Pending' ? 'selected' : '') . ">Pending</option>
                                <option value='Confirmed' " . ($row['status'] == 'Confirmed' ? 'selected' : '') . ">Confirmed</option>
                                <option value='Cancelled' " . ($row['status'] == 'Cancelled' ? 'selected' : '') . ">Cancelled</option>
                            </select>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='9'>No bookings found</td></tr>";
            }
            ?>
        </table>

        <a href="admin_logout.php" class="logout-btn">Logout</a>
    </section>

</body>
</html>

<?php $conn->close(); ?>
