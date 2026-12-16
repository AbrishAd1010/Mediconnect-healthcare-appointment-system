
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MediConnect | Home</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <!-- HERO SECTION -->
        <section class="hero" id="home">

            <div class="hero-content">
                <span class="tagline">WELCOME TO MediConnect</span>

                <h1>Your Health Is Our
                    <span>Priority</span>
                </h1>

                <p>
                    Get access to quality healthcare services.
                    Find experienced doctors and book your
                    appointments easily from anywhere.
                </p>

                <div class="hero-buttons">
                    <a href="doctors.php" class="primary-btn">
                        Find a Doctor
                    </a>

                    <a href="about.php" class="secondary-btn">
                        Learn More
                    </a>
                </div>
            </div>

            <div class="hero-image">
                <img src="images/hero.jpg" alt="Healthcare professionals">
            </div>

        </section>


        <!-- ABOUT SECTION -->
        <section class="about section-padding" id="about">

            <div class="section-heading">
                <span>ABOUT US</span>
                <h2>Taking Care of Your Health</h2>
                <p>
                    We are committed to providing reliable
                    healthcare services through experienced
                    medical professionals.
                </p>
            </div>

            <div class="about-content">

                <div class="about-image">
                    <img src="images/hero.jpg" alt="Healthcare team">
                </div>

                <div class="about-text">
                    <h3>Your Health Matters to Us</h3>

                    <p>
                        Our healthcare center aims to make
                        accessing medical services easier.
                        We connect patients with qualified
                        doctors through a simple appointment
                        management system.
                    </p>

                    <p>
                        Our goal is to provide a convenient
                        and organized healthcare experience.
                    </p>

                    <a href="about.php" class="primary-btn">
                        Read More
                    </a>
                </div>

            </div>

        </section>

        <section class="services section-padding" id="services">

            <div class="section-heading">
                <span>OUR SERVICES</span>
                <h2>MediConnect Services</h2>
                <p>Explore some of the medical services we offer.</p>
            </div>

            <div class="service-container">

                <div class="service-card">
                    <div class="service-icon">♡</div>
                    <h3>Cardiology</h3>
                    <p>Medical care focused on heart health.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">✚</div>
                    <h3>General Medicine</h3>
                    <p>General medical consultation and care.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">♧</div>
                    <h3>Pediatrics</h3>
                    <p>Healthcare services for children.</p>
                </div>

            </div>

        </section>



        <section class="doctors section-padding" id="doctors">

            <div class="section-heading">
                <span>OUR TEAM</span>
                <h2>Meet Our Doctors</h2>
                <p>
                    Get to know our professional medical team.
                </p>
            </div>

            <div class="doctor-container">

                <div class="doctor-card">
                    <img src="images/doctor1.jpg" alt="Doctor profile">

                    <div class="doctor-info">
                        <h3>Dr. John Smith</h3>
                        <p>Cardiologist</p>
                        <a href="doctors.php">View Profile</a>
                    </div>
                </div>

                <div class="doctor-card">
                    <img src="images/doctor2.jpg" alt="Doctor profile">

                    <div class="doctor-info">
                        <h3>Dr. Sarah Johnson</h3>
                        <p>Pediatrician</p>
                        <a href="doctors.php">View Profile</a>
                    </div>
                </div>

                <div class="doctor-card">
                    <img src="images/doctor3.jpg" alt="Doctor profile">

                    <div class="doctor-info">
                        <h3>Dr. Michael Brown</h3>
                        <p>General Physician</p>
                        <a href="doctors.php">View Profile</a>
                    </div>
                </div>

            </div>

            <div class="center-button">
                <a href="doctors.php" class="primary-btn">
                    View All Doctors
                </a>
            </div>

        </section>


        <section class="why-us section-padding">

            <div class="section-heading">
                <span>WHY CHOOSE US</span>
                <h2>Making Healthcare Easier</h2>
            </div>

            <div class="why-container">

                <div class="why-card">
                    <h3>Experienced Doctors</h3>
                    <p>Connect with qualified medical professionals.</p>
                </div>

                <div class="why-card">
                    <h3>Easy Appointments</h3>
                    <p>Request appointments without visiting the center.</p>
                </div>

                <div class="why-card">
                    <h3>Organized Services</h3>
                    <p>Manage and track your appointment requests.</p>
                </div>

            </div>

        </section>


        <section class="cta">
            <h2>Ready to Take Care of Your Health?</h2>

            <p>
                Find a doctor and request your appointment today.
            </p>

            <a href="register.php" class="cta-btn">
                Get Started
            </a>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>
