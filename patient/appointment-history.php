
<?php

session_start();

// Check whether the patient is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "patient") {
    header("Location: ../login.php");
    exit();
}

// Database connection
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

// Get patient ID
$sql = "SELECT patient_id FROM patients WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);
$patient_id = $patient["patient_id"];

// Fetch completed and cancelled appointments
$sql = "SELECT appointments.appointment_id,
               users.full_name AS doctor,
               doctors.specialization AS specialty,
               schedules.available_date,
               schedules.start_time,
               schedules.end_time,
               appointments.status
        FROM appointments
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        JOIN users ON doctors.user_id = users.user_id
        JOIN schedules ON appointments.schedule_id = schedules.schedule_id
        WHERE appointments.patient_id = :patient_id
        AND appointments.status IN ('completed', 'cancelled')
        ORDER BY schedules.available_date DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":patient_id" => $patient_id
]);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment History</title>
    <link rel="stylesheet" href="../css/patient.css">
</head>

<body>

<div class="dashboard-container">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/patient-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>Appointment History</h1>
                <p>View your previous appointments.</p>
            </div>

            <div class="appointment-section">

                <div class="table-responsive">

                    <table class="appointment-table">

                        <thead>
                            <tr>
                                <th>Doctor</th>
                                <th>Specialty</th>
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
                                            <?= htmlspecialchars($appointment["doctor"]) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($appointment["specialty"]) ?>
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
                                    <td colspan="5">You don't have any appointment history yet.</td>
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
