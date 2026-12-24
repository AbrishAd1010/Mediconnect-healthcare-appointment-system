<?php

session_start();

// Check whether a doctor is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "doctor") {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();


$user_id = $_SESSION["user_id"];


$sql = "SELECT doctor_id FROM doctors WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $user_id
]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);
$doctor_id = $doctor["doctor_id"];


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
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($schedules as $schedule): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($schedule['available_date']) ?></td>

                                        <td>
                                            <?= date("l", strtotime($schedule['available_date'])) ?>
                                        </td>

                                        <td>
                                            <?= date("h:i A", strtotime($schedule['start_time'])) ?>
                                            -
                                            <?= date("h:i A", strtotime($schedule['end_time'])) ?>
                                        </td>

                                        <td>
                                            <button type="button" class="action-btn reject-btn">
                                                Remove
                                            </button>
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