
<?php
$doctorName = "Dr. Sarah Johnson";

$doctor = [
    "name" => "Dr. Sarah Johnson",
    "email" => "sarah.johnson@example.com",
    "phone" => "+251 911 234 567",
    "gender" => "Female",
    "specialization" => "Cardiologist",
    "qualification" => "MD, Cardiology",
    "experience" => "8 Years",
    "address" => "Bahir Dar, Ethiopia"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>
<body>

<div class="dashboard-container">

    <?php include "../includes/doctor-sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/doctor-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>My Profile</h1>
                <p>View your personal and professional information.</p>
            </div>

            <div class="doctor-profile">

                <div class="profile-heading">
                    <div class="profile-avatar">SJ</div>
                    <div>
                        <h2><?= htmlspecialchars($doctor['name']) ?></h2>
                        <p><?= htmlspecialchars($doctor['specialization']) ?></p>
                    </div>
                </div>

                <div class="profile-details">

                    <div class="profile-item">
                        <label>Full Name</label>
                        <p><?= htmlspecialchars($doctor['name']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Email Address</label>
                        <p><?= htmlspecialchars($doctor['email']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Phone Number</label>
                        <p><?= htmlspecialchars($doctor['phone']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Gender</label>
                        <p><?= htmlspecialchars($doctor['gender']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Specialization</label>
                        <p><?= htmlspecialchars($doctor['specialization']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Qualification</label>
                        <p><?= htmlspecialchars($doctor['qualification']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Experience</label>
                        <p><?= htmlspecialchars($doctor['experience']) ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Address</label>
                        <p><?= htmlspecialchars($doctor['address']) ?></p>
                    </div>

                </div>

            </div>

        </section>

    </main>
</div>

</body>
</html>
