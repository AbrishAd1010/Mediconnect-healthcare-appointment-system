
<?php
$patientName = "Abrham";

// Temporary appointment history
$appointments = [
    [
        "doctor" => "Dr. Sarah Johnson",
        "specialty" => "Cardiologist",
        "date" => "November 15, 2026",
        "time" => "10:00 AM",
        "status" => "Completed"
    ],
    [
        "doctor" => "Dr. Michael Brown",
        "specialty" => "General Physician",
        "date" => "November 20, 2026",
        "time" => "11:00 AM",
        "status" => "Completed"
    ],
    [
        "doctor" => "Dr. Emily Wilson",
        "specialty" => "Dentist",
        "date" => "November 25, 2026",
        "time" => "02:00 PM",
        "status" => "Cancelled"
    ],
    [
        "doctor" => "Dr. David Smith",
        "specialty" => "Dermatologist",
        "date" => "December 2, 2026",
        "time" => "09:00 AM",
        "status" => "Completed"
    ]
];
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
                            <?php foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td><?= htmlspecialchars($appointment['doctor']) ?></td>
                                    <td><?= htmlspecialchars($appointment['specialty']) ?></td>
                                    <td><?= htmlspecialchars($appointment['date']) ?></td>
                                    <td><?= htmlspecialchars($appointment['time']) ?></td>
                                    <td>
                                        <span class="status <?= strtolower($appointment['status']) ?>">
                                            <?= htmlspecialchars($appointment['status']) ?>
                                        </span>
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
