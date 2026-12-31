<?php

session_start();

// Check whether the admin is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Connect to database
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

// Get all contact messages
$sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$stmt = $conn->query($sql);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | MediConnect</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

    <?php include '../includes/admin-sidebar.php'; ?>

    <main class="admin-main messages-page">

        <div class="messages-header">
            <h1>Contact Messages</h1>
            <p>Messages submitted by visitors.</p>
        </div>
        <div class="table-container messages-table-container">

            <table class="messages-table">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date Received</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($messages) > 0): ?>

                        <?php foreach ($messages as $message): ?>

                            <tr>
                                <td><?= htmlspecialchars($message["name"]) ?></td>
                                <td><?= htmlspecialchars($message["email"]) ?></td>
                                <td><?= htmlspecialchars($message["subject"]) ?></td>
                                <td><?= nl2br(htmlspecialchars($message["message"])) ?></td>
                                <td><?= date("M d, Y h:i A", strtotime($message["created_at"])) ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">No messages received yet.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </main>

</body>
</html>