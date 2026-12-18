
<?php
$doctorName = "Dr. Sarah Johnson";

// Temporary appointment data
$appointments = [
    [
        "patient" => "John Smith",
        "date" => "December 18, 2026",
        "time" => "10:00 AM",
        "reason" => "Regular checkup",
        "status" => "Pending"
    ],
    [
        "patient" => "Mary Johnson",
        "date" => "December 19, 2026",
        "time" => "11:00 AM",
        "reason" => "Chest pain",
        "status" => "Confirmed"
    ],
    [
        "patient" => "David Brown",
        "date" => "December 20, 2026",
        "time" => "02:00 PM",
        "reason" => "Follow-up visit",
        "status" => "Pending"
    ],
    [
        "patient" => "James Wilson",
        "date" => "December 21, 2026",
        "time" => "09:00 AM",
        "reason" => "Regular checkup",
        "status" => "Confirmed"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>
<body>

<div class="dashboard-container">

    <?php include "../includes/doctor-sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/doctor-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>Appointments</h1>
                <p>View and manage your appointment requests.</p>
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
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($appointments as $appointment): ?>
                                <tr>
                                    <td><?= htmlspecialchars($appointment['patient']) ?></td>
                                    <td><?= htmlspecialchars($appointment['date']) ?></td>
                                    <td><?= htmlspecialchars($appointment['time']) ?></td>
                                    <td><?= htmlspecialchars($appointment['reason']) ?></td>

                                    <td>
                                        <span class="status <?= strtolower($appointment['status']) ?>">
                                            <?= htmlspecialchars($appointment['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($appointment['status'] === "Pending"): ?>
                                            <button class="action-btn confirm-btn" type="button">
                                                Confirm
                                            </button>

                                            <button class="action-btn reject-btn" type="button">
                                                Reject
                                            </button>
                                        <?php else: ?>
                                            <span class="action-text">No action</span>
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
