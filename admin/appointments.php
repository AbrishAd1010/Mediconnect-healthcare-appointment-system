
<?php
$adminName = "Admin";

// Temporary appointment data
$appointments = [
    [
        "patient" => "John Smith",
        "doctor" => "Dr. Sarah Johnson",
        "date" => "December 18, 2026",
        "time" => "10:00 AM",
        "reason" => "Regular checkup",
        "status" => "Pending"
    ],
    [
        "patient" => "Mary Johnson",
        "doctor" => "Dr. Michael Brown",
        "date" => "December 19, 2026",
        "time" => "11:00 AM",
        "reason" => "Chest pain",
        "status" => "Confirmed"
    ],
    [
        "patient" => "David Brown",
        "doctor" => "Dr. Sarah Johnson",
        "date" => "December 20, 2026",
        "time" => "02:00 PM",
        "reason" => "Follow-up visit",
        "status" => "Pending"
    ],
    [
        "patient" => "James Wilson",
        "doctor" => "Dr. James Wilson",
        "date" => "December 21, 2026",
        "time" => "09:00 AM",
        "reason" => "Regular checkup",
        "status" => "Completed"
    ],
    [
        "patient" => "Emily Davis",
        "doctor" => "Dr. Robert Smith",
        "date" => "December 22, 2026",
        "time" => "01:00 PM",
        "reason" => "General consultation",
        "status" => "Cancelled"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="dashboard-container">

    <?php include "../includes/admin-sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/admin-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>Manage Appointments</h1>
                <p>View all patient appointments and their current status.</p>
            </div>

            <div class="appointment-section">

                <h2>All Appointments</h2>

                <div class="table-responsive">

                    <table class="appointment-table">

                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($appointments as $appointment): ?>

                                <tr>
                                    <td><?= htmlspecialchars($appointment['patient']) ?></td>
                                    <td><?= htmlspecialchars($appointment['doctor']) ?></td>
                                    <td><?= htmlspecialchars($appointment['date']) ?></td>
                                    <td><?= htmlspecialchars($appointment['time']) ?></td>
                                    <td><?= htmlspecialchars($appointment['reason']) ?></td>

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
