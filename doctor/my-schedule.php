
<?php

session_start();

// Check whether a doctor is logged in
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

$sql = "SELECT doctors.doctor_id, users.full_name
        FROM doctors
        JOIN users ON doctors.user_id = users.user_id
        WHERE doctors.user_id = :user_id";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":user_id" => $user_id
]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);
$doctor_id = $doctor["doctor_id"];

// Remove a schedule
if (isset($_POST["remove_schedule"])) {

    $schedule_id = $_POST["schedule_id"];

    $sql = "DELETE FROM schedules
            WHERE schedule_id = :schedule_id
            AND doctor_id = :doctor_id
            AND is_booked = 0
            AND NOT EXISTS (
                SELECT 1
                FROM appointments
                WHERE appointments.schedule_id = schedules.schedule_id
            )";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":schedule_id" => $schedule_id,
        ":doctor_id" => $doctor_id
    ]);

    if ($stmt->rowCount() > 0) {
        $_SESSION["scheduleMessage"] = "Schedule removed successfully!";
    } else {
        $_SESSION["scheduleMessage"] = "Schedule could not be removed. It may be booked or linked to an appointment.";
    }

    header("Location: my-schedule.php");
    exit();

// Add a new schedule
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {

    $date = $_POST["date"];
    $start_time = $_POST["start_time"];
    $end_time = $_POST["end_time"];

    $sql = "INSERT INTO schedules
            (doctor_id, available_date, start_time, end_time)
            VALUES
            (:doctor_id, :available_date, :start_time, :end_time)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":doctor_id" => $doctor_id,
        ":available_date" => $date,
        ":start_time" => $start_time,
        ":end_time" => $end_time
    ]);

    $_SESSION["scheduleMessage"] = "Schedule added successfully!";

    header("Location: my-schedule.php");
    exit();
}

// Retrieve the success message
if (isset($_SESSION["scheduleMessage"])) {
    $successMessage = $_SESSION["scheduleMessage"];
    unset($_SESSION["scheduleMessage"]);
}

// Get all schedules belonging to this doctor
$sql = "SELECT schedule_id, available_date, start_time, end_time, is_booked
        FROM schedules
        WHERE doctor_id = :doctor_id
        ORDER BY available_date, start_time";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":doctor_id" => $doctor_id
]);

$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/doctor-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/doctor-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>My Schedule</h1>
                    <p>Manage your available appointment dates and times.</p>
                </div>

                <?php if (isset($successMessage)): ?>
                    <p class="success-message">
                        <?= htmlspecialchars($successMessage) ?>
                    </p>
                <?php endif; ?>

                <div class="schedule-container">

                    <h2>Add Available Time</h2>

                    <form class="schedule-form" action="" method="POST">

                        <div class="form-group">
                            <label for="date">Select Date</label>
                            <input type="date" id="date" name="date" required>
                        </div>

                        <div class="form-group">
                            <label for="start_time">Start Time</label>
                            <input type="time" id="start_time" name="start_time" required>
                        </div>

                        <div class="form-group">
                            <label for="end_time">End Time</label>
                            <input type="time" id="end_time" name="end_time" required>
                        </div>

                        <button type="submit">Add Schedule</button>

                    </form>

                </div>

                <div class="appointment-section">

                    <h2>Available Time Slots</h2>

                    <div class="table-responsive">

                        <table class="appointment-table">

                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Day</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($schedules as $schedule): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars($schedule["available_date"]) ?>
                                        </td>

                                        <td>
                                            <?= date("l", strtotime($schedule["available_date"])) ?>
                                        </td>

                                        <td>
                                            <?= date("h:i A", strtotime($schedule["start_time"])) ?>
                                            -
                                            <?= date("h:i A", strtotime($schedule["end_time"])) ?>
                                        </td>

                                        <td>
                                            <?= $schedule["is_booked"] == 1 ? "Booked" : "Available" ?>
                                        </td>

                                        <td>

                                            <?php if ($schedule["is_booked"] == 0): ?>

                                                <form action="" method="POST">

                                                    <input type="hidden"
                                                        name="schedule_id"
                                                        value="<?= $schedule["schedule_id"] ?>">

                                                    <button
                                                        type="submit"
                                                        name="remove_schedule"
                                                        class="action-btn reject-btn">
                                                        Remove
                                                    </button>

                                                </form>

                                            <?php else: ?>

                                                Booked

                                            <?php endif; ?>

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
