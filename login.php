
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

                    <div class="auth-input-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                    <div class="auth-input-group">
                        <label for="password">Password</label>

                        <div class="password-field">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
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
