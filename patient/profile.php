
<?php
$patientName = "Abrham";

// Temporary patient information
$patient = [
    "full_name" => "Abrham Adguachew",
    "email" => "abrham@example.com",
    "phone" => "+251 912 345 678",
    "gender" => "Male",
    "date_of_birth" => "2005-05-15",
    "address" => "Bahir Dar, Ethiopia"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/patient.css">
</head>
<body>

<div class="dashboard-container">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/patient-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>My Profile</h1>
                <p>View your personal information.</p>
            </div>

            <div class="profile-container">

                <div class="profile-header">
                    <div class="profile-avatar">
                        <?= strtoupper(substr($patient['full_name'], 0, 1)) ?>
                    </div>

                    <div>
                        <h2><?= htmlspecialchars($patient['full_name']) ?></h2>
                        <p>Patient</p>
                    </div>
                </div>

                <div class="profile-details">

                    <div class="profile-item">
                        <label>Full Name</label>
                        <p><?= htmlspecialchars($patient['full_name']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Email Address</label>
                        <p><?= htmlspecialchars($patient['email']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Phone Number</label>
                        <p><?= htmlspecialchars($patient['phone']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Gender</label>
                        <p><?= htmlspecialchars($patient['gender']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Date of Birth</label>
                        <p><?= htmlspecialchars($patient['date_of_birth']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Address</label>
                        <p><?= htmlspecialchars($patient['address']) ?></p>
                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
