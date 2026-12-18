
<?php
$adminName = "Admin";

$admin = [
    "name" => "System Administrator",
    "email" => "admin@mediconnect.com",
    "phone" => "+251 911 234 567",
    "role" => "Administrator",
    "address" => "Bahir Dar, Ethiopia"
];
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
                        <h2><?= htmlspecialchars($admin['name']) ?></h2>
                        <p><?= htmlspecialchars($admin['role']) ?></p>
                    </div>
                </div>

                <div class="profile-details">

                    <div class="profile-item">
                        <label>Full Name</label>
                        <p><?= htmlspecialchars($admin['name']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Email Address</label>
                        <p><?= htmlspecialchars($admin['email']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Phone Number</label>
                        <p><?= htmlspecialchars($admin['phone']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Role</label>
                        <p><?= htmlspecialchars($admin['role']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Address</label>
                        <p><?= htmlspecialchars($admin['address']) ?></p>
                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
