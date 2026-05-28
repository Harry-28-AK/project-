<?php
session_start();
include 'db_connect.php';

// Ensure only admin can access
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<script>alert('Unauthorized Access!'); window.location.href='admin_login.php';</script>";
    exit();
}

// Fetch all contact queries
$sql = "SELECT * FROM contact_queries ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Client Queries</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <section class="admin-dashboard">
        <h1>Admin - Manage Client Queries</h1>

        <!-- Display all queries in a single line -->
        <div class="query-list">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <span class="query-item">
                    <b><?php echo htmlspecialchars($row['name']); ?></b> (<?php echo htmlspecialchars($row['email']); ?>) - 
                    <i><?php echo htmlspecialchars($row['subject']); ?></i> |
                </span>
            <?php } ?>
        </div>

        <br><br>

        <!-- Table starts from a new line -->
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Submitted At</th>
                <th>Reply</th>
            </tr>
            <?php
            $result->data_seek(0); // Reset pointer for table display
            while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <form action="send_reply.php" method="POST">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
                        <input type="hidden" name="query_id" value="<?php echo $row['id']; ?>">
                        <textarea name="reply_message" placeholder="Write your reply..." required></textarea>
                        <button type="submit">Send Reply</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>

        <a href="admin_logout.php" class="logout-btn">Logout</a>
    </section>

</body>
</html>

<?php $conn->close(); ?>
