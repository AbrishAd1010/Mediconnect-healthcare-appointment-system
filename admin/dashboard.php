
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

// Get admin name
$adminName = $_SESSION["full_name"];

// Count doctors
$sql = "SELECT COUNT(*) FROM users WHERE role = 'doctor'";
$stmt = $conn->query($sql);
$totalDoctors = $stmt->fetchColumn();

// Count patients
// Count patients
$sql = "SELECT COUNT(*) FROM patients";
$stmt = $conn->query($sql);
$totalPatients = $stmt->fetchColumn();

// Count all appointments
$sql = "SELECT COUNT(*) FROM appointments";
$stmt = $conn->query($sql);
$totalAppointments = $stmt->fetchColumn();

// Count pending appointments
$sql = "SELECT COUNT(*) FROM appointments WHERE status = 'pending'";
$stmt = $conn->query($sql);
$pendingAppointments = $stmt->fetchColumn();

// Fetch recent appointments
$sql = "SELECT
            patient_user.full_name AS patient_name,
            doctor_user.full_name AS doctor_name,
            schedules.available_date,
            schedules.start_time,
            schedules.end_time,
            appointments.status
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        JOIN users AS patient_user ON patients.user_id = patient_user.user_id
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        JOIN users AS doctor_user ON doctors.user_id = doctor_user.user_id
        JOIN schedules ON appointments.schedule_id = schedules.schedule_id
        ORDER BY appointments.created_at DESC
        LIMIT 5";

$stmt = $conn->query($sql);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

                                <?php if (empty($appointments)): ?>

                                    <tr>
                                        <td colspan="5">There are no appointments yet.</td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($appointments as $appointment): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($appointment["patient_name"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($appointment["doctor_name"]) ?>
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
