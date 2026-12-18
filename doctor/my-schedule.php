
<?php
$doctorName = "Dr. Sarah Johnson";

// Temporary available schedule
$schedules = [
    [
        "date" => "December 20, 2026",
        "day" => "Sunday",
        "time" => "09:00 AM"
    ],
    [
        "date" => "December 20, 2026",
        "day" => "Sunday",
        "time" => "10:00 AM"
    ],
    [
        "date" => "December 21, 2026",
        "day" => "Monday",
        "time" => "11:00 AM"
    ],
    [
        "date" => "December 22, 2026",
        "day" => "Tuesday",
        "time" => "02:00 PM"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>
<body >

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
                        <label for="time">Select Time</label>
                        <input type="time" id="time" name="time" required>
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
                                    <td><?= htmlspecialchars($schedule['date']) ?></td>
                                    <td><?= htmlspecialchars($schedule['day']) ?></td>
                                    <td><?= htmlspecialchars($schedule['time']) ?></td>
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
