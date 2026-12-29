
<?php

session_start();

// Check whether the doctor is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "doctor") {
    header("Location: ../login.php");
    exit();
}

// Connect to database
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

// Get the logged-in doctor's ID
$user_id = $_SESSION["user_id"];

$sql = "SELECT doctor_id FROM doctors WHERE user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->execute([":user_id" => $user_id]);

$doctor_id = $stmt->fetchColumn();

// Fetch completed and cancelled appointments
$sql = "SELECT
            appointments.appointment_id,
            users.full_name AS patient_name,
            schedules.available_date,
            schedules.start_time,
            schedules.end_time,
            appointments.reason,
            appointments.status
        FROM appointments
        JOIN patients ON appointments.patient_id = patients.patient_id
        JOIN users ON patients.user_id = users.user_id
        JOIN schedules ON appointments.schedule_id = schedules.schedule_id
        WHERE appointments.doctor_id = :doctor_id
        AND appointments.status IN ('completed', 'cancelled')
        ORDER BY schedules.available_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([":doctor_id" => $doctor_id]);

$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment History</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/doctor-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/doctor-header.php"; ?>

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
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($appointments)): ?>

                                    <tr>
                                        <td colspan="5">
                                            You don't have any appointment history yet.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($appointments as $appointment): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($appointment["patient_name"]) ?>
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
                                                <?= htmlspecialchars($appointment["reason"]) ?>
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
