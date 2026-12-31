
<?php

session_start();

// Check whether the patient is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "patient") {
    header("Location: ../login.php");
    exit();
}

// Connect to database
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

// Get logged-in patient's information
$user_id = $_SESSION["user_id"];
$patientName = $_SESSION["full_name"];

// Get patient_id using the logged-in user's ID
$sql = "SELECT patient_id FROM patients WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);
$stmt->execute([":user_id" => $user_id]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

$patient_id = $patient["patient_id"];

// Count total appointments
$sql = "SELECT COUNT(*) FROM appointments
        WHERE patient_id = :patient_id";

$stmt = $conn->prepare($sql);
$stmt->execute([":patient_id" => $patient_id]);

$totalAppointments = $stmt->fetchColumn();


// Count upcoming appointments
$sql = "SELECT COUNT(*)
        FROM appointments a
        JOIN schedules s ON a.schedule_id = s.schedule_id
        WHERE a.patient_id = :patient_id
        AND s.available_date >= CURDATE()
        AND a.status IN ('pending', 'confirmed')";

$stmt = $conn->prepare($sql);
$stmt->execute([":patient_id" => $patient_id]);

$upcomingAppointments = $stmt->fetchColumn();


// Count pending appointments
$sql = "SELECT COUNT(*) FROM appointments
        WHERE patient_id = :patient_id
        AND status = 'pending'";

$stmt = $conn->prepare($sql);
$stmt->execute([":patient_id" => $patient_id]);

$pendingAppointments = $stmt->fetchColumn();


// Count completed appointments
$sql = "SELECT COUNT(*) FROM appointments
        WHERE patient_id = :patient_id
        AND status = 'completed'";

$stmt = $conn->prepare($sql);
$stmt->execute([":patient_id" => $patient_id]);

$completedAppointments = $stmt->fetchColumn();


// Get upcoming appointment details
$sql = "SELECT
            u.full_name AS doctor_name,
            d.specialization,
            s.available_date,
            s.start_time,
            a.status

        FROM appointments a

        JOIN doctors d
            ON a.doctor_id = d.doctor_id

        JOIN users u
            ON d.user_id = u.user_id

        JOIN schedules s
            ON a.schedule_id = s.schedule_id

        WHERE a.patient_id = :patient_id
        AND s.available_date >= CURDATE()
        AND a.status IN ('pending', 'confirmed')

        ORDER BY s.available_date ASC, s.start_time ASC
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->execute([":patient_id" => $patient_id]);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

                <!-- Welcome Section -->
                <div class="welcome-section">
                    <h1>
                        Welcome, <?= htmlspecialchars($patientName) ?>!
                    </h1>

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

                                <?php if (count($appointments) > 0): ?>

                                    <?php foreach ($appointments as $appointment): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($appointment["doctor_name"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($appointment["specialization"]) ?>
                                            </td>

                                            <td>
                                                <?= date("F d, Y", strtotime($appointment["available_date"])) ?>
                                            </td>

                                            <td>
                                                <?= date("h:i A", strtotime($appointment["start_time"])) ?>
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
                                        <td colspan="5">
                                            You have no upcoming appointments.
                                        </td>
                                    </tr>

                                <?php endif; ?>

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
