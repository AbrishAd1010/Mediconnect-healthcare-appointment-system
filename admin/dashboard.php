<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}


$adminName = "Admin";

$totalDoctors = 5;
$totalPatients = 120;
$totalAppointments = 45;
$pendingAppointments = 8;

// Temporary appointment data
$appointments = [
    [
        "patient" => "John Smith",
        "doctor" => "Dr. Sarah Johnson",
        "date" => "December 18, 2026",
        "time" => "10:00 AM",
        "status" => "Pending"
    ],
    [
        "patient" => "Mary Johnson",
        "doctor" => "Dr. Michael Brown",
        "date" => "December 18, 2026",
        "time" => "11:00 AM",
        "status" => "Confirmed"
    ],
    [
        "patient" => "David Brown",
        "doctor" => "Dr. Sarah Johnson",
        "date" => "December 19, 2026",
        "time" => "02:00 PM",
        "status" => "Pending"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/admin-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/admin-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>Welcome, Administrator</h1>
                    <p>Here's an overview of your healthcare center.</p>
                </div>

                <!-- Statistics -->
                <div class="stats-container">

                    <div class="stat-card">
                        <h3>Total Doctors</h3>
                        <p><?= $totalDoctors ?></p>
                    </div>

                    <div class="stat-card">
                        <h3>Total Patients</h3>
                        <p><?= $totalPatients ?></p>
                    </div>

                    <div class="stat-card">
                        <h3>Total Appointments</h3>
                        <p><?= $totalAppointments ?></p>
                    </div>

                    <div class="stat-card">
                        <h3>Pending Appointments</h3>
                        <p><?= $pendingAppointments ?></p>
                    </div>

                </div>

                <!-- Recent Appointments -->
                <div class="appointment-section">

                    <h2>Recent Appointments</h2>

                    <div class="table-responsive">

                        <table class="appointment-table">

                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($appointments as $appointment): ?>

                                    <tr>
                                        <td><?= htmlspecialchars($appointment['patient']) ?></td>
                                        <td><?= htmlspecialchars($appointment['doctor']) ?></td>
                                        <td><?= htmlspecialchars($appointment['date']) ?></td>
                                        <td><?= htmlspecialchars($appointment['time']) ?></td>

                                        <td>
                                            <span class="status <?= strtolower($appointment['status']) ?>">
                                                <?= htmlspecialchars($appointment['status']) ?>
                                            </span>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>