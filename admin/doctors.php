
<?php
$adminName = "Admin";

// Temporary doctor data
$doctors = [
    [
        "name" => "Dr. Sarah Johnson",
        "specialization" => "Cardiologist",
        "email" => "sarah@example.com",
        "phone" => "+251 911 234 567",
        "status" => "Active"
    ],
    [
        "name" => "Dr. Michael Brown",
        "specialization" => "Dermatologist",
        "email" => "michael@example.com",
        "phone" => "+251 922 345 678",
        "status" => "Active"
    ],
    [
        "name" => "Dr. Emily Davis",
        "specialization" => "Pediatrician",
        "email" => "emily@example.com",
        "phone" => "+251 933 456 789",
        "status" => "Inactive"
    ],
    [
        "name" => "Dr. James Wilson",
        "specialization" => "Neurologist",
        "email" => "james@example.com",
        "phone" => "+251 944 567 890",
        "status" => "Active"
    ],
    [
        "name" => "Dr. Robert Smith",
        "specialization" => "General Practitioner",
        "email" => "robert@example.com",
        "phone" => "+251 955 678 901",
        "status" => "Active"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<div class="dashboard-container">

    <?php include "../includes/admin-sidebar.php"; ?>

    <main class="main-content">

        <?php include "../includes/admin-header.php"; ?>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h1>Manage Doctors</h1>
                <p>View and manage registered doctors in your healthcare center.</p>
            </div>

            <div class="appointment-section">

                <h2>Registered Doctors</h2>

                <div class="table-responsive">

                    <table class="appointment-table">

                        <thead>
                            <tr>
                                <th>Doctor Name</th>
                                <th>Specialization</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($doctors as $doctor): ?>

                                <tr>
                                    <td><?= htmlspecialchars($doctor['name']) ?></td>
                                    <td><?= htmlspecialchars($doctor['specialization']) ?></td>
                                    <td><?= htmlspecialchars($doctor['email']) ?></td>
                                    <td><?= htmlspecialchars($doctor['phone']) ?></td>

                                    <td>
                                        <span class="status <?= strtolower($doctor['status']) ?>">
                                            <?= htmlspecialchars($doctor['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <button type="button" class="action-btn confirm-btn">
                                            <?= $doctor['status'] === "Active" ? "Deactivate" : "Activate" ?>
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
