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

// Get all appointments
$sql = "SELECT
            appointments.appointment_id,
            patient_user.full_name AS patient_name,
            doctor_user.full_name AS doctor_name,
            schedules.available_date,
            schedules.start_time,
            schedules.end_time,
            appointments.reason,
            appointments.status
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        JOIN users AS patient_user ON patients.user_id = patient_user.user_id
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        JOIN users AS doctor_user ON doctors.user_id = doctor_user.user_id
        JOIN schedules ON appointments.schedule_id = schedules.schedule_id
        ORDER BY appointments.created_at DESC";

$stmt = $conn->query($sql);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/admin-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/admin-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>Manage Appointments</h1>
                    <p>View all patient appointments and their current status.</p>
                </div>

                <div class="appointment-section">

                    <h2>All Appointments</h2>

                    <div class="table-responsive">

                        <table class="appointment-table">

                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (count($appointments) > 0): ?>

                                    <?php foreach ($appointments as $appointment): ?>

                                        <tr>
                                            <td><?= htmlspecialchars($appointment['patient_name']) ?></td>

                                            <td><?= htmlspecialchars($appointment['doctor_name']) ?></td>

                                            <td><?= date("F d, Y", strtotime($appointment['available_date'])) ?></td>

                                            <td><?= date("h:i A", strtotime($appointment['start_time'])) ?></td>

                                            <td><?= htmlspecialchars($appointment['reason']) ?></td>

                                            <td>
                                                <span class="status <?= strtolower($appointment['status']) ?>">
                                                    <?= htmlspecialchars(ucfirst($appointment['status'])) ?>
                                                </span>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6">No appointments found.</td>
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