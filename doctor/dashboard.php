<?php

session_start();

// Check whether the doctor is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "doctor") {
    header("Location: ../login.php");
    exit();
}

// Database connection
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

// Get doctor's information
$sql = "SELECT doctor_id, specialization
        FROM doctors
        WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

$doctor_id = $doctor["doctor_id"];
$doctorName = $_SESSION["full_name"];

// Get appointment statistics
$sql = "SELECT
        COUNT(*) AS total,
        SUM(status = 'pending') AS pending,
        SUM(status = 'confirmed') AS confirmed,
        SUM(status = 'completed') AS completed,
        SUM(status = 'cancelled') AS cancelled
        FROM appointments
        WHERE doctor_id = :doctor_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":doctor_id" => $doctor_id
]);

$stats = $stmt->fetch(PDO::FETCH_ASSOC);

$totalAppointments = $stats["total"];
$pendingAppointments = $stats["pending"] ?? 0;
$confirmedAppointments = $stats["confirmed"] ?? 0;
$completedAppointments = $stats["completed"] ?? 0;


// Fetch today's appointments
$sql = "SELECT users.full_name AS patient,
               schedules.available_date,
               schedules.start_time,
               schedules.end_time,
               appointments.status
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        JOIN users ON patients.user_id = users.user_id
        JOIN schedules ON appointments.schedule_id = schedules.schedule_id
        WHERE appointments.doctor_id = :doctor_id
        AND schedules.available_date = CURDATE()
        ORDER BY schedules.start_time";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":doctor_id" => $doctor_id
]);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                    <div class="stat-card">
                        <h2><?= $stats["cancelled"] ?></h2> 
                        <p>
                           Cancelled Appointments
                        </p>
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

                                <?php if (count($appointments) > 0): ?>

                                    <?php foreach ($appointments as $appointment): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($appointment["patient"]) ?>
                                            </td>

                                            <td>
                                                <?= date("F d, Y", strtotime($appointment["available_date"])) ?>
                                            </td>

                                            <td>
                                                <?= date("h:i A", strtotime($appointment["start_time"])) ?>
                                                -
                                                <?= date("h:i A", strtotime($appointment["end_time"])) ?>
                                            </td>

                                            <td>
                                                <span class="status <?= strtolower($appointment["status"]) ?>">
                                                    <?= htmlspecialchars(ucfirst($appointment["status"])) ?>
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="4">No appointments scheduled for today.</td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>