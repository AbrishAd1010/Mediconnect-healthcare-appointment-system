
<?php
$patientName = "Abrham";

// Temporary doctor data
$doctors = [
    [
        "id" => 1,
        "name" => "Dr. Sarah Johnson",
        "specialty" => "Cardiologist"
    ],
    [
        "id" => 2,
        "name" => "Dr. Michael Brown",
        "specialty" => "General Physician"
    ],
    [
        "id" => 3,
        "name" => "Dr. Emily Wilson",
        "specialty" => "Dentist"
    ],
    [
        "id" => 4,
        "name" => "Dr. David Smith",
        "specialty" => "Dermatologist"
    ],
    [
        "id" => 5,
        "name" => "Dr. James Anderson",
        "specialty" => "Neurologist"
    ]
];

// Temporary available time slots
$timeSlots = [
    "09:00 AM",
    "10:00 AM",
    "11:00 AM",
    "01:00 PM",
    "02:00 PM",
    "03:00 PM"
];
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

                <form action="" method="POST" class="booking-form">

                    <div class="form-group">
                        <label for="doctor">Select Doctor</label>

                        <select name="doctor" id="doctor" required>
                            <option value="">Choose a doctor</option>

                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?= $doctor['id'] ?>">
                                    <?= htmlspecialchars($doctor['name']) ?>
                                    - <?= htmlspecialchars($doctor['specialty']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date">Appointment Date</label>
                        <input type="date" name="date" id="date" required>
                    </div>

                    <div class="form-group">
                        <label for="time">Available Time</label>

                        <select name="time" id="time" required>
                            <option value="">Choose a time</option>

                            <?php foreach ($timeSlots as $time): ?>
                                <option value="<?= htmlspecialchars($time) ?>">
                                    <?= htmlspecialchars($time) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reason">Reason for Visit</label>
                        <textarea
                            name="reason"
                            id="reason"
                            rows="4"
                            placeholder="Briefly describe your reason for visiting..."
                            required
                        ></textarea>
                    </div>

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
