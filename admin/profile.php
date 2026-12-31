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

// Get admin information
$user_id = $_SESSION["user_id"];

// Update admin profile
if (isset($_POST["update_profile"])) {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];

    $sql = "UPDATE users
            SET full_name = :full_name,
                email = :email
            WHERE user_id = :user_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":full_name" => $full_name,
        ":email" => $email,
        ":user_id" => $user_id
    ]);

    // Update the session name
    $_SESSION["full_name"] = $full_name;

    // Return to the profile page
    header("Location: profile.php");
    exit();
}

$sql = "SELECT full_name, email, role
        FROM users
        WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $user_id
]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/admin-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/admin-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>My Profile</h1>
                    <p>View your administrator information.</p>
                </div>

                <div class="admin-profile">

                    <div class="profile-heading">
                        <div class="profile-avatar">AD</div>

                        <div>
                            <h2><?= htmlspecialchars($admin['full_name']) ?></h2>
                            <p><?= htmlspecialchars(ucfirst($admin['role'])) ?></p>
                        </div>
                    </div>

                    <div class="profile-details">

                        <form method="POST" action="">

                            <div class="profile-item">
                                <label>Full Name</label>
                                <input type="text" name="full_name" value="<?= htmlspecialchars($admin['full_name']) ?>"
                                    required>
                            </div>

                            <div class="profile-item">
                                <label>Email Address</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>"
                                    required>
                            </div>

                            <div class="profile-item">
                                <label>Role</label>
                                <p><?= htmlspecialchars(ucfirst($admin['role'])) ?></p>
                            </div>

                            <button type="submit" name="update_profile">
                                Update Profile
                            </button>

                        </form>

                    </div>

                </div>

            </section>

        </main>

    </div>
    \
</body>

</html>