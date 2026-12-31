
<?php

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $gender = $_POST["gender"];
    $role = $_POST["role"];

    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if ($password !== $confirm_password) {

        $errorMessage = "Passwords do not match!";

    } else {

        require_once __DIR__ . "/config/database.php";

        $database = new Database();
        $conn = $database->connect();

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {

            $conn->beginTransaction();

            // Insert basic account information
            $sql = "INSERT INTO users (full_name, email, password, role)
                    VALUES (:full_name, :email, :password, :role)";

            $insert = $conn->prepare($sql);

            $insert->execute([
                ":full_name" => $full_name,
                ":email" => $email,
                ":password" => $hashed_password,
                ":role" => $role
            ]);

            $user_id = $conn->lastInsertId();

            // Insert patient information
            if ($role === "patient") {

                $sql = "INSERT INTO patients (user_id, phone, gender)
                        VALUES (:user_id, :phone, :gender)";

                $insert = $conn->prepare($sql);

                $insert->execute([
                    ":user_id" => $user_id,
                    ":phone" => $phone,
                    ":gender" => $gender
                ]);

            }

            // Insert doctor information
            elseif ($role === "doctor") {

                $specialization = trim($_POST["specialization"]);
                $qualification = trim($_POST["qualification"]);
                $experience = $_POST["experience"];

                $sql = "INSERT INTO doctors
                        (user_id, specialization, qualification, experiance, phone, gender)
                        VALUES
                        (:user_id, :specialization, :qualification, :experiance, :phone, :gender)";

                $insert = $conn->prepare($sql);

                $insert->execute([
                    ":user_id" => $user_id,
                    ":specialization" => $specialization,
                    ":qualification" => $qualification,
                    ":experiance" => $experience,
                    ":phone" => $phone,
                    ":gender" => $gender
                ]);
            }

            $conn->commit();

            header("Location: login.php");
            exit();

        } catch (PDOException $e) {

            $conn->rollBack();

            $errorMessage = "Registration failed. This email may already be registered.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | MediConnect</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

    <main class="auth-page register-page">

        <section class="auth-image">
            <div class="auth-image-content">
                <h1>Join Our MediConnect Community</h1>
                <p>
                    Create your account and make managing your healthcare
                    appointments easier and more convenient.
                </p>
            </div>
        </section>

        <section class="auth-form-section">

            <div class="auth-form-container register-container">

                <a href="index.php" class="auth-logo">
                    MediConnect
                </a>

                <div class="auth-heading">
                    <h2>Create Your Account</h2>
                    <p>Register as a patient or doctor to get started.</p>
                </div>

                <form action="register.php" method="POST" id="registerForm">

                    <?php if ($errorMessage !== ""): ?>
                        <div class="login-error">
                            <?= htmlspecialchars($errorMessage) ?>
                        </div>
                    <?php endif; ?>

                    <div class="auth-input-group">
                        <label for="role">Register As</label>

                        <select id="role" name="role" required>
                            <option value="patient">Patient</option>
                            <option value="doctor"
                                <?= (($_POST["role"] ?? "") === "doctor") ? "selected" : "" ?>>
                                Doctor
                            </option>
                        </select>
                    </div>

                    <div class="auth-input-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name"
                            placeholder="Enter your full name"
                            value="<?= htmlspecialchars($_POST["full_name"] ?? "") ?>"
                            required>
                    </div>

                    <div class="auth-input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email"
                            placeholder="Enter your email address"
                            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                            required>
                    </div>

                    <div class="auth-input-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                            placeholder="Enter your phone number"
                            value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>"
                            required>
                    </div>

                    <div class="auth-input-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select your gender</option>
                            <option value="male"
                                <?= (($_POST["gender"] ?? "") === "male") ? "selected" : "" ?>>
                                Male
                            </option>
                            <option value="female"
                                <?= (($_POST["gender"] ?? "") === "female") ? "selected" : "" ?>>
                                Female
                            </option>
                            <option value="other"
                                <?= (($_POST["gender"] ?? "") === "other") ? "selected" : "" ?>>
                                Other
                            </option>
                        </select>
                    </div>

                    <!-- Doctor Information -->
                    <div id="doctorFields" style="display: none;">

                        <div class="auth-input-group">
                            <label for="specialization">Specialization</label>
                            <input type="text" id="specialization" name="specialization"
                                placeholder="e.g. Cardiologist"
                                value="<?= htmlspecialchars($_POST["specialization"] ?? "") ?>">
                        </div>

                        <div class="auth-input-group">
                            <label for="qualification">Qualification</label>
                            <input type="text" id="qualification" name="qualification"
                                placeholder="e.g. MD"
                                value="<?= htmlspecialchars($_POST["qualification"] ?? "") ?>">
                        </div>

                        <div class="auth-input-group">
                            <label for="experience">Years of Experience</label>
                            <input type="number" id="experience" name="experience"
                                min="0" placeholder="e.g. 5"
                                value="<?= htmlspecialchars($_POST["experience"] ?? "") ?>">
                        </div>

                    </div>

                    <div class="auth-input-group">
                        <label for="password">Password</label>

                        <div class="password-field">
                            <input type="password" id="password" name="password"
                                placeholder="Create a password" minlength="8" required>

                            <button type="button" class="password-toggle" data-target="password">
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="auth-input-group">
                        <label for="confirm_password">Confirm Password</label>

                        <div class="password-field">
                            <input type="password" id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm your password"
                                minlength="8" required>

                            <button type="button" class="password-toggle"
                                data-target="confirm_password">
                                Show
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="auth-submit-btn">
                        Create Account
                    </button>

                </form>

                <p class="auth-switch">
                    Already have an account?
                    <a href="login.php">Login here</a>
                </p>

                <a href="index.php" class="back-home">
                    Back to Home
                </a>

            </div>

        </section>

    </main>

    <script src="js/auth.js"></script>

</body>
</html>
