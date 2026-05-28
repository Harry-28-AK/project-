<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<script>alert('Unauthorized Access!'); window.location.href='admin_login.php';</script>";
    exit();
}

// Fetch bookings
$bookings_query = "SELECT * FROM bookings ORDER BY created_at DESC";
$bookings_result = $conn->query($bookings_query);

// Fetch contact queries
$contact_query = "SELECT * FROM contact_queries ORDER BY created_at DESC";
$contact_result = $conn->query($contact_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Sidebar Navigation -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="admin_dashboard.php">Dashboard</a></li>
        <li><a href="admin_queries.php">View Queries</a></li>
        <li><a href="admin_logout.php">Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="admin-dashboard">
    <h1>Welcome, Admin</h1>

    <h2>Recent Bookings</h2>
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
        <?php while ($row = $bookings_result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['phone']; ?></td>
            <td><?= $row['destination']; ?></td>
            <td><?= $row['guests']; ?></td>
            <td><?= $row['arrival_date']; ?></td>
            <td><?= $row['leaving_date']; ?></td>
            <td><b><?= $row['status']; ?></b></td>
            <td>
                <select onchange="updateStatus(<?= $row['id']; ?>, this.value)">
                    <option value="Pending" <?= ($row['status'] == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="Confirmed" <?= ($row['status'] == 'Confirmed' ? 'selected' : ''); ?>>Confirmed</option>
                    <option value="Cancelled" <?= ($row['status'] == 'Cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                </select>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h2>Recent Queries</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Message</th>
        </tr>
        <?php while ($query = $contact_result->fetch_assoc()) { ?>
        <tr>
            <td><?= $query['name']; ?></td>
            <td><?= $query['email']; ?></td>
            <td><?= $query['phone']; ?></td>
            <td><?= $query['subject']; ?></td>
            <td><?= $query['message']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <a href="admin_logout.php" class="logout-btn">Logout</a>
</div>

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

</body>
</html>

<?php $conn->close(); ?>
