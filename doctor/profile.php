<?php

session_start();

// Check whether the doctor is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "doctor") {
    header("Location: ../login.php");
    exit();
}

// Connect to database
require_once __DIR__ . "/../config/database.php";

$database = new Database();
$conn = $database->connect();

$user_id = $_SESSION["user_id"];

// Get the doctor's ID
$sql = "SELECT doctor_id FROM doctors WHERE user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->execute([":user_id" => $user_id]);

$doctor_id = $stmt->fetchColumn();

// Update profile information
if (isset($_POST["update_profile"])) {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $gender = $_POST["gender"];
    $specialization = trim($_POST["specialization"]);
    $qualification = trim($_POST["qualification"]);
    $experiance = $_POST["experiance"];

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

    // Update doctors table
    $sql = "UPDATE doctors
            SET phone = :phone,
                gender = :gender,
                specialization = :specialization,
                qualification = :qualification,
                experiance = :experiance
            WHERE doctor_id = :doctor_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":phone" => $phone,
        ":gender" => $gender,
        ":specialization" => $specialization,
        ":qualification" => $qualification,
        ":experiance" => $experiance,
        ":doctor_id" => $doctor_id
    ]);

    // Update the doctor's name in the session
    $_SESSION["full_name"] = $full_name;

    $_SESSION["profileMessage"] = "Profile updated successfully!";

    header("Location: profile.php");
    exit();
}

// Fetch doctor's current information
$sql = "SELECT
            users.full_name,
            users.email,
            doctors.phone,
            doctors.gender,
            doctors.specialization,
            doctors.qualification,
            doctors.experiance
        FROM doctors
        JOIN users ON doctors.user_id = users.user_id
        WHERE doctors.doctor_id = :doctor_id";

$stmt = $conn->prepare($sql);
$stmt->execute([":doctor_id" => $doctor_id]);

$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

// Get success message
$profileMessage = $_SESSION["profileMessage"] ?? "";
unset($_SESSION["profileMessage"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/doctor.css">
</head>

<body>

    <div class="dashboard-container">

        <?php include "../includes/doctor-sidebar.php"; ?>

        <main class="main-content">

            <?php include "../includes/doctor-header.php"; ?>

            <section class="dashboard-content">

                <div class="welcome-section">
                    <h1>My Profile</h1>
                    <p>View and update your personal and professional information.</p>
                </div>

                <?php if ($profileMessage): ?>
                    <p class="profile-success">
                        <?= htmlspecialchars($profileMessage) ?>
                    </p>
                <?php endif; ?>

                <div class="doctor-profile">

                    <div class="profile-heading">

                        <div class="profile-avatar">DR</div>

                        <div>
                            <h2><?= htmlspecialchars($doctor["full_name"]) ?></h2>
                            <p><?= htmlspecialchars($doctor["specialization"]) ?></p>
                        </div>

                    </div>

                    <form method="POST">

                        <div class="profile-details">

                            <div class="profile-item">
                                <label>Full Name</label>
                                <input type="text" name="full_name"
                                    value="<?= htmlspecialchars($doctor["full_name"]) ?>" required>
                            </div>

                            <div class="profile-item">
                                <label>Email Address</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($doctor["email"]) ?>"
                                    required>
                            </div>

                            <div class="profile-item">
                                <label>Phone Number</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($doctor["phone"] ?? "") ?>">
                            </div>

                            <div class="profile-item">
                                <label>Gender</label>
                                <select name="gender" required>
                                    <option value="Male" <?= $doctor["gender"] === "Male" ? "selected" : "" ?>>
                                        Male
                                    </option>

                                    <option value="Female" <?= $doctor["gender"] === "Female" ? "selected" : "" ?>>
                                        Female
                                    </option>
                                </select>
                            </div>

                            <div class="profile-item">
                                <label>Specialization</label>
                                <input type="text" name="specialization"
                                    value="<?= htmlspecialchars($doctor["specialization"]) ?>" required>
                            </div>

                            <div class="profile-item">
                                <label>Qualification</label>
                                <input type="text" name="qualification"
                                    value="<?= htmlspecialchars($doctor["qualification"]) ?>" required>
                            </div>

                            <div class="profile-item">
                                <label>Experience (Years)</label>
                                <input type="number" name="experience" min="0"
                                    value="<?= htmlspecialchars($doctor["experiance"]) ?>" required>
                            </div>

                        </div>

                        <button type="submit" name="update_profile">
                            Update Profile
                        </button>

                    </form>

                </div>

            </section>

        </main>

    </div>

</body>

</html>