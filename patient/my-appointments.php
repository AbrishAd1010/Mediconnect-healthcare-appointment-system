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

// Get the patient's ID
$sql = "SELECT patient_id FROM patients WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);
$patient_id = $patient["patient_id"];


// Cancel appointment
if (isset($_POST["cancel_appointment"])) {

    $appointment_id = $_POST["appointment_id"];

    // Update appointment status
    $sql = "UPDATE appointments
            SET status = 'cancelled'
            WHERE appointment_id = :appointment_id
            AND patient_id = :patient_id
            AND status IN ('pending', 'confirmed')";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":appointment_id" => $appointment_id,
        ":patient_id" => $patient_id
    ]);

    // Make the schedule available again
    if ($stmt->rowCount() > 0) {

        $sql = "UPDATE schedules
                SET is_booked = 0
                WHERE schedule_id = (
                    SELECT schedule_id
                    FROM appointments
                    WHERE appointment_id = :appointment_id
                )";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":appointment_id" => $appointment_id
        ]);
    }

    header("Location: my-appointments.php");
    exit();
}


// Fetch appointments from the database
$sql = "SELECT appointments.appointment_id,
               users.full_name AS doctor,
               doctors.specialization AS specialty,
               schedules.available_date,
               schedules.start_time,
               schedules.end_time,
               appointments.reason,
               appointments.status
        FROM appointments
        JOIN doctors ON appointments.doctor_id = doctors.doctor_id
        JOIN users ON doctors.user_id = users.user_id
        JOIN schedules ON appointments.schedule_id = schedules.schedule_id
        WHERE appointments.patient_id = :patient_id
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
    <title>My Appointments</title>
    <link rel="stylesheet" href="../css/patient.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/patient-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>My Appointments</h1>
                    <p>View and manage your appointments.</p>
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
                                    <th>Action</th>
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
                                            <td>
                                                <?php if (
                                                    $appointment["status"] === "pending" ||
                                                    $appointment["status"] === "confirmed"
                                                ): ?>

                                                    <form method="POST">
                                                        <input type="hidden" name="appointment_id" value="<?= $appointment["appointment_id"] ?>"
                                                        >

                                                        <button type="submit" name="cancel_appointment">
                                                            Cancel
                                                        </button>
                                                    </form>

                                                <?php else: ?>

                                                    <span>---</span>

                                                <?php endif; ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="6">You haven't booked any appointments yet.</td>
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