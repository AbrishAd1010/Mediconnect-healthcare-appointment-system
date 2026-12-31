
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

// Get patient ID
$sql = "SELECT patient_id FROM patients WHERE user_id = :user_id";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);
$patient_id = $patient["patient_id"];

// Get selected doctor
$selectedDoctor = $_GET["doctor"] ?? $_POST["doctor_id"] ?? "";

$bookingError = "";

// Fetch only approved doctors
$sql = "SELECT doctors.doctor_id,
               users.full_name,
               doctors.specialization
        FROM doctors
        JOIN users ON doctors.user_id = users.user_id
        WHERE doctors.status = 'approved'";

$stmt = $conn->prepare($sql);
$stmt->execute();

$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch available schedules for the selected doctor
$schedules = [];

if (!empty($selectedDoctor)) {

    $sql = "SELECT schedule_id,
                   available_date,
                   start_time,
                   end_time
            FROM schedules
            WHERE doctor_id = :doctor_id
            AND is_booked = 0
            AND available_date >= CURDATE()
            ORDER BY available_date, start_time";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":doctor_id" => $selectedDoctor
    ]);

    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Process appointment booking
if (isset($_POST["book_appointment"])) {

    $doctor_id = $_POST["doctor_id"];
    $schedule_id = $_POST["schedule_id"];
    $reason = trim($_POST["reason"]);

    // Check whether the doctor is still approved
    $sql = "SELECT doctor_id
            FROM doctors
            WHERE doctor_id = :doctor_id
            AND status = 'approved'";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":doctor_id" => $doctor_id
    ]);

    $approvedDoctor = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check whether the selected schedule is still available
    $sql = "SELECT schedule_id
            FROM schedules
            WHERE schedule_id = :schedule_id
            AND doctor_id = :doctor_id
            AND is_booked = 0
            AND available_date >= CURDATE()";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":schedule_id" => $schedule_id,
        ":doctor_id" => $doctor_id
    ]);

    $availableSchedule = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$approvedDoctor) {

        $bookingError = "This doctor is not available for booking.";

    } elseif (!$availableSchedule) {

        $bookingError = "Sorry, this appointment time is no longer available.";

    } else {

        // Insert appointment
        $sql = "INSERT INTO appointments
                (patient_id, doctor_id, schedule_id, reason)
                VALUES
                (:patient_id, :doctor_id, :schedule_id, :reason)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":patient_id" => $patient_id,
            ":doctor_id" => $doctor_id,
            ":schedule_id" => $schedule_id,
            ":reason" => $reason
        ]);

        // Mark schedule as booked
        $sql = "UPDATE schedules
                SET is_booked = 1
                WHERE schedule_id = :schedule_id
                AND is_booked = 0";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":schedule_id" => $schedule_id
        ]);

        $_SESSION["bookingMessage"] = "Appointment booked successfully!";

        header("Location: my-appointments.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../css/patient.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/patient-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>Book an Appointment</h1>
                    <p>Select a doctor and choose your preferred appointment time.</p>
                </div>

                <div class="booking-container">

                    <!-- Select Doctor -->
                    <form action="" method="GET" class="booking-form">

                        <div class="form-group">

                            <label for="doctor">Select Doctor</label>

                            <select name="doctor" id="doctor"
                                onchange="this.form.submit()" required>

                                <option value="">Choose a doctor</option>

                                <?php foreach ($doctors as $doctor): ?>

                                    <option value="<?= $doctor["doctor_id"] ?>"
                                        <?= $selectedDoctor == $doctor["doctor_id"] ? "selected" : "" ?>>

                                        <?= htmlspecialchars($doctor["full_name"]) ?>
                                        - <?= htmlspecialchars($doctor["specialization"]) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </form>

                    <!-- Book Appointment -->
                    <form action="" method="POST" class="booking-form">

                        <input type="hidden" name="doctor_id"
                            value="<?= htmlspecialchars((string)$selectedDoctor) ?>">

                        <div class="form-group">

                            <label for="time">Available Date and Time</label>

                            <select name="schedule_id" id="time" required>

                                <option value="">Choose an available time</option>

                                <?php foreach ($schedules as $schedule): ?>

                                    <option value="<?= $schedule["schedule_id"] ?>">

                                        <?= date("d M Y", strtotime($schedule["available_date"])) ?>

                                        -

                                        <?= date("h:i A", strtotime($schedule["start_time"])) ?>

                                        to

                                        <?= date("h:i A", strtotime($schedule["end_time"])) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <?php if (!empty($selectedDoctor) && count($schedules) === 0): ?>

                                <p>No available appointments for this doctor.</p>

                            <?php endif; ?>

                        </div>

                        <div class="form-group">

                            <label for="reason">Reason for Visit</label>

                            <textarea name="reason" id="reason" rows="4"
                                placeholder="Briefly describe your reason for visiting..."
                                required></textarea>

                        </div>

                        <?php if ($bookingError !== ""): ?>

                            <p class="login-error">
                                <?= htmlspecialchars($bookingError) ?>
                            </p>

                        <?php endif; ?>

                        <button type="submit" name="book_appointment">
                            Book Appointment
                        </button>

                    </form>

                </div>

            </section>

        </main>

    </div>

</body>

</html>
