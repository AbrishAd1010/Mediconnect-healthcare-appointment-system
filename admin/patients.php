
<?php

session_start();

// Check whether the admin is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Connect to database
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

// Fetch all registered patients
$sql = "SELECT
            patients.patient_id,
            users.full_name,
            users.email,
            patients.phone,
            patients.gender,
            patients.date_of_birth,
            patients.address,
            users.created_at
        FROM patients
        JOIN users ON patients.user_id = users.user_id
        ORDER BY patients.patient_id DESC";

$stmt = $conn->query($sql);

$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                                    <th>Date of Birth</th>
                                    <th>Registration Date</th>
                                    <th>Address</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($patients)): ?>

                                    <tr>
                                        <td colspan="7">
                                            There are no registered patients yet.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($patients as $patient): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($patient["full_name"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($patient["email"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($patient["phone"] ?? "") ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($patient["gender"] ?? "") ?>
                                            </td>

                                            <td>
                                                <?= !empty($patient["date_of_birth"])
                                                    ? date("F d, Y", strtotime($patient["date_of_birth"]))
                                                    : "Not provided" ?>
                                            </td>

                                            <td>
                                                <?= date("F d, Y", strtotime($patient["created_at"])) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($patient["address"] ?? "") ?>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>
