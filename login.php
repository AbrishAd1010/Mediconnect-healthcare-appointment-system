<?php

session_start();

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    require_once __DIR__ . "/config/database.php";

    $database = new Database();
    $conn = $database->connect();

    $sql = "SELECT * FROM users WHERE email = :email";

    $login = $conn->prepare($sql);

    $login->execute([
        ":email" => $email
    ]);

    $user = $login->fetch(PDO::FETCH_ASSOC);

    // Check email and password
    if (!$user || !password_verify($password, $user["password"])) {

        $errorMessage = "Invalid email or password.";

    } else {

        // Check doctor's approval status
        if ($user["role"] === "doctor") {

            $sql = "SELECT status FROM doctors WHERE user_id = :user_id";

            $check = $conn->prepare($sql);

            $check->execute([
                ":user_id" => $user["user_id"]
            ]);

            $doctor = $check->fetch(PDO::FETCH_ASSOC);

            if (!$doctor || $doctor["status"] !== "approved") {

                $errorMessage = "Your doctor account has not been approved yet.";

            }
        }

        // Continue login only if there is no error
        if ($errorMessage === "") {

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "patient") {

                header("Location: patient/dashboard.php");

            } elseif ($user["role"] === "doctor") {

                header("Location: doctor/dashboard.php");

            } elseif ($user["role"] === "admin") {

                header("Location: admin/dashboard.php");
            }

            exit();
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MediConnect</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

    <main class="auth-page">

        <section class="auth-image">
            <div class="auth-image-content">
                <h1>Your Health, Our Priority</h1>
                <p>
                    Access your MediConnect account to manage appointments,
                    connect with doctors, and take control of your health.
                </p>
            </div>
        </section>

        <section class="auth-form-section">

            <div class="auth-form-container">

                <a href="index.php" class="auth-logo">
                    MediConnect
                </a>

                <div class="auth-heading">
                    <h2>Welcome Back</h2>
                    <p>Sign in to continue to your account.</p>
                </div>

                <form action="login.php" method="POST" id="loginForm">
                    <?php if ($errorMessage !== ""): ?>
                        <div class="login-error">
                            <?= htmlspecialchars($errorMessage) ?>
                        </div>
                    <?php endif; ?>

                    <div class="auth-input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required
                            autocomplete="off">
                    </div>

                    <div class="auth-input-group">
                        <label for="password">Password</label>

                        <div class="password-field">
                            <input type="password" id="password" name="password" placeholder="Enter your password"
                                required autocomplete="new-password">

                            <button type="button" class="password-toggle" data-target="password">
                                Show
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="auth-submit-btn">
                        Login
                    </button>

                </form>

                <p class="auth-switch">
                    Don't have an account?
                    <a href="register.php">Create an account</a>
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