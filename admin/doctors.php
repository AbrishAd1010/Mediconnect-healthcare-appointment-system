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

// Approve doctor
if (isset($_POST["approve_doctor"])) {

    $doctor_id = $_POST["doctor_id"];

    $sql = "UPDATE doctors
            SET status = 'approved'
            WHERE doctor_id = :doctor_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":doctor_id" => $doctor_id
    ]);

    header("Location: doctors.php");
    exit();
}

// Reject doctor
if (isset($_POST["reject_doctor"])) {

    $doctor_id = $_POST["doctor_id"];

    $sql = "UPDATE doctors
            SET status = 'rejected'
            WHERE doctor_id = :doctor_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":doctor_id" => $doctor_id
    ]);

    header("Location: doctors.php");
    exit();
}

// Fetch all registered doctors
$sql = "SELECT
            doctors.doctor_id,
            users.full_name,
            users.email,
            doctors.phone,
            doctors.specialization,
            doctors.qualification,
            doctors.experiance,
            doctors.status
        FROM doctors
        JOIN users ON doctors.user_id = users.user_id
        ORDER BY doctors.doctor_id DESC";

$stmt = $conn->query($sql);

$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                    <p>View registered doctors in your healthcare center.</p>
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
                                    <th>Qualification</th>
                                    <th>Experience</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($doctors)): ?>

                                    <tr>
                                        <td colspan="6">
                                            There are no registered doctors yet.
                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($doctors as $doctor): ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($doctor["full_name"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($doctor["specialization"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($doctor["email"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($doctor["phone"] ?? "") ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($doctor["qualification"]) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($doctor["experiance"]) ?> Years
                                            </td>
                                            <td>
                                            <td>
                                                <?php if ($doctor["status"] === "pending"): ?>
                                                    <div class="approve-reject-form">

                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="doctor_id"
                                                                value="<?= $doctor["doctor_id"] ?>">

                                                            <button type="submit" name="approve_doctor" class="approve-btn">
                                                                Approve
                                                            </button>
                                                        </form>

                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="doctor_id"
                                                                value="<?= $doctor["doctor_id"] ?>">

                                                            <button type="submit" name="reject_doctor" class="reject-btn">
                                                                Reject
                                                            </button>
                                                        </form>
                                                    </div>

                                                <?php else: ?>

                                                    <?= htmlspecialchars(ucfirst($doctor["status"])) ?>

                                                <?php endif; ?>
                                            </td>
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