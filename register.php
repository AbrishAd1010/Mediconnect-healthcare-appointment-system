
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
                    <p>Register as a patient to get started.</p>
                </div>

                <form action="register.php" method="POST" id="registerForm">

                    <div class="auth-input-group">
                        <label for="full_name">Full Name</label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="auth-input-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            required
                        >
                    </div>

                    <div class="auth-input-group">
                        <label for="phone">Phone Number</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="Enter your phone number"
                            required
                        >
                    </div>

                    <div class="auth-input-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select your gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="auth-input-group">
                        <label for="password">Password</label>

                        <div class="password-field">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Create a password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                data-target="password"
                            >
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="auth-input-group">
                        <label for="confirm_password">Confirm Password</label>

                        <div class="password-field">
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm your password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                data-target="confirm_password"
                            >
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
