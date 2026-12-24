<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "patient") {
    header("Location: ../login.php");
    exit();
}


// Temporary sample data
$patientName = "Abrham";

$totalAppointments = 8;
$upcomingAppointments = 2;
$pendingAppointments = 1;
$completedAppointments = 5;

$appointments = [
    [
        "doctor" => "Dr. Sarah Johnson",
        "specialty" => "Cardiologist",
        "date" => "December 20, 2026",
        "time" => "10:00 AM",
        "status" => "Confirmed"
    ],
    [
        "doctor" => "Dr. Michael Brown",
        "specialty" => "General Physician",
        "date" => "December 22, 2026",
        "time" => "11:00 AM",
        "status" => "Pending"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | MediConnect</title>
    <link rel="stylesheet" href="../css/patient.css">
</head>

<body>

    <div class="dashboard-container">


        <?php include "../includes/sidebar.php"; ?>

        <main class="main-content">

            <!-- Header -->
            <?php include "../includes/patient-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>Welcome, <?= htmlspecialchars($patientName) ?>!</h1>
                    <p>Here is an overview of your appointments.</p>
                </div>

                <!-- Statistics -->
                <div class="stats-container">

                    <div class="stat-card">
                        <h3>Total Appointments</h3>
                        <p><?= $totalAppointments ?></p>
                    </div>

                    <div class="stat-card">
                        <h3>Upcoming</h3>
                        <p><?= $upcomingAppointments ?></p>
                    </div>

                    <div class="stat-card">
                        <h3>Pending</h3>
                        <p><?= $pendingAppointments ?></p>
                    </div>

                    <div class="stat-card">
                        <h3>Completed</h3>
                        <p><?= $completedAppointments ?></p>
                    </div>

                </div>

                <!-- Upcoming Appointments -->
                <section class="appointments-section">

                    <div class="section-heading">
                        <h2>Upcoming Appointments</h2>
                        <a href="my-appointments.php">View All</a>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($appointments as $appointment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($appointment["doctor"]) ?></td>
                                        <td><?= htmlspecialchars($appointment["specialty"]) ?></td>
                                        <td><?= htmlspecialchars($appointment["date"]) ?></td>
                                        <td><?= htmlspecialchars($appointment["time"]) ?></td>
                                        <td>
                                            <span class="status <?= strtolower($appointment["status"]) ?>">
                                                <?= htmlspecialchars($appointment["status"]) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>

                        </table>
                    </div>

                    <a href="book-appointment.php" class="book-btn">
                        Book an Appointment
                    </a>

                </section>

            </section>

        </main>

    </div>

    <script src="../js/patient.js"></script>
</body>

</html>