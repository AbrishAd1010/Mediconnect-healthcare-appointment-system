<?php



session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "doctor") {
    header("Location: ../login.php");
    exit();
}


$doctorName = "Dr. Sarah Johnson";

$totalAppointments = 12;
$pendingAppointments = 4;
$confirmedAppointments = 5;
$completedAppointments = 3;

// Temporary appointment data
$appointments = [
    [
        "patient" => "John Smith",
        "date" => "December 16, 2026",
        "time" => "10:00 AM",
        "status" => "Confirmed"
    ],
    [
        "patient" => "Mary Johnson",
        "date" => "December 16, 2026",
        "time" => "11:00 AM",
        "status" => "Pending"
    ],
    [
        "patient" => "David Brown",
        "date" => "December 16, 2026",
        "time" => "02:00 PM",
        "status" => "Confirmed"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/doctor-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/doctor-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>Welcome, <?= htmlspecialchars($doctorName) ?></h1>
                    <p>Here's an overview of your appointments.</p>
                </div>

                <div class="stats-container">

                    <div class="stat-card">
                        <h2><?= $totalAppointments ?></h2>
                        <p>Total Appointments</p>
                    </div>

                    <div class="stat-card">
                        <h2><?= $pendingAppointments ?></h2>
                        <p>Pending Requests</p>
                    </div>

                    <div class="stat-card">
                        <h2><?= $confirmedAppointments ?></h2>
                        <p>Confirmed</p>
                    </div>

                    <div class="stat-card">
                        <h2><?= $completedAppointments ?></h2>
                        <p>Completed</p>
                    </div>

                </div>

                <div class="appointment-section">

                    <h2>Today's Appointments</h2>

                    <div class="table-responsive">
                        <table class="appointment-table">

                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($appointments as $appointment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($appointment['patient']) ?></td>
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