
<?php
$adminName = "Admin";

// Temporary patient data
$patients = [
    [
        "name" => "John Smith",
        "email" => "john@example.com",
        "phone" => "+251 911 234 567",
        "gender" => "Male",
        "registered" => "December 10, 2026",
        "status" => "Active"
    ],
    [
        "name" => "Mary Johnson",
        "email" => "mary@example.com",
        "phone" => "+251 922 345 678",
        "gender" => "Female",
        "registered" => "December 11, 2026",
        "status" => "Active"
    ],
    [
        "name" => "David Brown",
        "email" => "david@example.com",
        "phone" => "+251 933 456 789",
        "gender" => "Male",
        "registered" => "December 12, 2026",
        "status" => "Inactive"
    ],
    [
        "name" => "Emily Wilson",
        "email" => "emily@example.com",
        "phone" => "+251 944 567 890",
        "gender" => "Female",
        "registered" => "December 14, 2026",
        "status" => "Active"
    ],
    [
        "name" => "James Taylor",
        "email" => "james@example.com",
        "phone" => "+251 955 678 901",
        "gender" => "Male",
        "registered" => "December 15, 2026",
        "status" => "Active"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="dashboard-container">

    <?php include "../includes/admin-sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/admin-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>Manage Patients</h1>
                <p>View registered patients in your healthcare center.</p>
            </div>

            <div class="appointment-section">

                <h2>Registered Patients</h2>

                <div class="table-responsive">

                    <table class="appointment-table">

                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($patients as $patient): ?>

                                <tr>
                                    <td><?= htmlspecialchars($patient['name']) ?></td>
                                    <td><?= htmlspecialchars($patient['email']) ?></td>
                                    <td><?= htmlspecialchars($patient['phone']) ?></td>
                                    <td><?= htmlspecialchars($patient['gender']) ?></td>
                                    <td><?= htmlspecialchars($patient['registered']) ?></td>

                                    <td>
                                        <span class="status <?= strtolower($patient['status']) ?>">
                                            <?= htmlspecialchars($patient['status']) ?>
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
