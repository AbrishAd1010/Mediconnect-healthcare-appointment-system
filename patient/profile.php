<?php

session_start();


if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "patient") {
    header("Location: ../login.php");
    exit();
}

require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $gender = $_POST["gender"];
    $date_of_birth = $_POST["date_of_birth"];
    $address = trim($_POST["address"]);

    // Update users table
    $sql = "UPDATE users
            SET full_name = :full_name,
                email = :email
            WHERE user_id = :user_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":full_name" => $full_name,
        ":email" => $email,
        ":user_id" => $user_id
    ]);

    // Update patients table
    $sql = "UPDATE patients
            SET phone = :phone,
                gender = :gender,
                date_of_birth = :date_of_birth,
                address = :address
            WHERE user_id = :user_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":phone" => $phone,
        ":gender" => $gender,
        ":date_of_birth" => $date_of_birth ?: null,
        ":address" => $address,
        ":user_id" => $user_id
    ]);

    $_SESSION["full_name"] = $full_name;

    $_SESSION["successMessage"] = "Profile updated successfully!";

    header("Location: profile.php");
    exit();
}


$sql = "SELECT users.full_name, users.email,
               patients.phone, patients.gender,
               patients.date_of_birth, patients.address
        FROM users
        JOIN patients ON users.user_id = patients.user_id
        WHERE users.user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $user_id
]);

$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_SESSION["successMessage"])) {
    $successMessage = $_SESSION["successMessage"];
    unset($_SESSION["successMessage"]);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/patient.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/patient-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>My Profile</h1>
                    <p>View your personal information.</p>
                </div>

                <div class="profile-container">

                    <div class="profile-header">
                        <div class="profile-avatar">
                            <?= strtoupper(substr($patient['full_name'], 0, 1)) ?>
                        </div>

                        <div>
                            <h2><?= htmlspecialchars($patient['full_name']) ?></h2>
                            <p>Patient</p>
                        </div>
                    </div>
                    <?php if (isset($successMessage)): ?>
                        <p class="success-message">
                            <?= htmlspecialchars($successMessage) ?>
                        </p>
                    <?php endif; ?>

                    <div class="profile-details">
                        <form action="profile.php" method="POST" class="profile-details">

                            <div class="profile-item">
                                <label>Full Name</label>
                                <input type="text" name="full_name"
                                    value="<?= htmlspecialchars($patient['full_name']) ?>" required>
                            </div>

                            <div class="profile-item">
                                <label>Email Address</label>
                                <input id="pemail" type="email" name="email"
                                    value="<?= htmlspecialchars($patient['email']) ?>" required>
                            </div>

                            <div class="profile-item">
                                <label>Phone Number</label>
                                <input type="text" name="phone"
                                    value="<?= htmlspecialchars($patient['phone'] ?? '') ?>">
                            </div>

                            <div class="profile-item">
                                <label>Gender</label>
                                <select name="gender">
                                    <option value="male" <?= $patient['gender'] === 'male' ? 'selected' : '' ?>>Male
                                    </option>
                                    <option value="female" <?= $patient['gender'] === 'female' ? 'selected' : '' ?>>Female
                                    </option>
                                    <option value="other" <?= $patient['gender'] === 'other' ? 'selected' : '' ?>>Other
                                    </option>
                                </select>
                            </div>

                            <div class="profile-item">
                                <label>Date of Birth</label>
                                <input type="date" name="date_of_birth"
                                    value="<?= htmlspecialchars($patient['date_of_birth'] ?? '') ?>">
                            </div>

                            <div class="profile-item">
                                <label>Address</label>
                                <input type="text" name="address"
                                    value="<?= htmlspecialchars($patient['address'] ?? '') ?>">
                            </div>

                            <button type="submit" name="update_profile">Update Profile</button>

                        </form>


                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>