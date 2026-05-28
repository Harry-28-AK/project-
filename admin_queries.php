<?php
session_start();
include 'db_connect.php'; // Include database connection

// Fetch contact queries from the database
$sql = "SELECT * FROM contact_queries ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Client Queries</title>
<link rel="stylesheet" href="style.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

:root {
    --primary-color: #ff6600;
    --secondary-color: #f4f4f4;
    --text-color: #333;
    --white: #fff;
    --dark-bg: #222;
    --border-color: #ddd;
}

/* General Styles */
* {
    font-family: 'Nunito', sans-serif;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    text-transform: capitalize;
    outline: none;
    border: none;
    text-decoration: none;
    transition: all 0.2s linear;
}

/* Page Layout */
body {
    background: var(--secondary-color);
    padding: 20px;
}

/* Dashboard Section */
.admin-dashboard {
    width: 90%;
    margin: 0 auto;
    text-align: center;
}

.admin-dashboard h1 {
    font-size: 2.5rem;
    color: var(--text-color);
    margin-bottom: 20px;
}

/* Query List */
.query-list {
    font-size: 1.2rem;
    padding: 10px;
    background: #f8f8f8;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.query-item {
    display: inline-block;
    margin: 5px;
    padding: 5px;
    color: var(--text-color);
}

.query-item b {
    color: var(--primary-color);
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    background: var(--white);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

table th,
table td {
    padding: 15px;
    text-align: center;
    border: 1px solid var(--border-color);
    font-size: 16px;
}

table th {
    background: var(--primary-color);
    color: var(--white);
    text-transform: uppercase;
}

table tr:nth-child(even) {
    background: #f9f9f9;
}

table tr:hover {
    background: rgba(255, 102, 0, 0.1);
}

/* Reply Form */
textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    font-size: 1rem;
    resize: vertical;
}

/* Buttons */
button,
.logout-btn {
    background: var(--primary-color);
    color: var(--white);
    padding: 8px 12px;
    font-size: 1rem;
    cursor: pointer;
    border-radius: 5px;
    transition: 0.3s ease;
    margin-top: 8px;
    text-align: center;
}

button:hover,
.logout-btn:hover {
    background: #d35400;
}

.logout-btn {
    display: inline-block;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .admin-dashboard {
        width: 100%;
    }

    table {
        font-size: 14px;
    }

    textarea {
        width: 90%;
    }

    button {
        width: 90%;
    }
}

</style>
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

    <h1>Client Queries</h1>


    <!-- Table starts from new line -->
    <table border="1">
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
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['subject']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <form action="send_reply.php" method="POST">
                    <input type="hidden" name="email" value="<?php echo $row['email']; ?>">
                    <input type="hidden" name="query_id" value="<?php echo $row['id']; ?>">
                    <textarea name="reply_message" placeholder="Write your reply..." required></textarea>
                    <button type="submit">Send Reply</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>

<?php $conn->close(); ?>
