<?php

require_once __DIR__ . "/config/database.php";

$database = new Database();
$conn = $database->connect();

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    $sql = "INSERT INTO contact_messages (name, email, subject, message)
            VALUES (:name, :email, :subject, :message)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":subject" => $subject,
        ":message" => $message
    ]);

    $successMessage = "Your message has been sent successfully!";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | HealthCare</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <section class="contact-hero">
            <div class="contact-hero-content">
                <span class="subtitle">GET IN TOUCH</span>
                <h1>We Are Here to Help You</h1>
                <p>
                    Have a question or need assistance?
                    Contact our team and we will be happy to help.
                </p>
            </div>
        </section>

        <section class="contact-intro">
            <span class="subtitle">CONTACT OUR TEAM</span>
            <h2>We Would Love to Hear From You</h2>
            <p>
                Whether you have questions about our medical services,
                appointments, or healthcare professionals, feel free
                to reach out to us.
            </p>
        </section>

        <section class="contact-container">

            <!-- Contact Information -->
            <div class="contact-information">

                <h2>Contact Information</h2>
                <p class="contact-description">
                    You can reach us through any of the following
                    communication channels.
                </p>

                <div class="contact-item">
                    <div class="contact-icon">01</div>
                    <div>
                        <h3>Phone Number</h3>
                        <p>+251 900 000 000</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">02</div>
                    <div>
                        <h3>Email Address</h3>
                        <p>info@mediconnect.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">03</div>
                    <div>
                        <h3>Our Location</h3>
                        <p>Your Healthcare Center Address</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">04</div>
                    <div>
                        <h3>Working Hours</h3>
                        <p>Monday - Saturday</p>
                        <p>8:00 AM - 5:00 PM</p>
                    </div>
                </div>

                <div class="contact-note">
                    <h3>Need Medical Assistance?</h3>
                    <p>
                        For appointment-related questions,
                        please contact our support team.
                    </p>
                </div>

            </div>

            <div class="contact-form-container">

                <h2>Send Us a Message</h2>
                <p>Fill in the form below and share your message with us.</p>

                <form id="contactForm" action="contact.php" method="POST">

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Enter message subject" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" rows="6" placeholder="Write your message here..."
                            required></textarea>
                    </div>

                    <button type="submit" class="send-message-btn">
                        Send Message
                    </button>

                    <p id="formStatus" class="form-status">
                        <?= $successMessage ?>
                    </p>

                </form>

            </div>

        </section>

        <section class="location-section">
            <div class="section-heading">
                <span class="subtitle">FIND US</span>
                <h2>Visit Our Healthcare Center</h2>
                <p>
                    We welcome you to visit our center during
                    our regular working hours.
                </p>
            </div>
        </section>

        <section class="contact-cta">
            <h2>Your Health Matters to Us</h2>
            <p>Find a qualified doctor and schedule your appointment today.</p>
            <a href="doctors.php">Explore Our Doctors</a>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>
    <script src="js/contact.js"></script>

</body>
</html>
