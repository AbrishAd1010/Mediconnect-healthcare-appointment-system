
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors | HealthCare</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <section class="doctors-hero">
            <div class="doctors-hero-content">
                <span class="subtitle">OUR MEDICAL TEAM</span>
                <h1>Meet Our Experienced Doctors</h1>
                <p>
                    Our dedicated team of medical professionals is committed
                    to providing quality healthcare and personalized treatment
                    for every patient.
                </p>
                <a href="#doctor-list" class="doctor-hero-btn">
                    Explore Our Doctors
                </a>
            </div>
        </section>

        <section class="doctors-intro">
            <span class="subtitle">PROFESSIONAL MEDICAL CARE</span>
            <h2>Qualified Professionals You Can Trust</h2>
            <p>
                We bring together experienced doctors from different medical
                specialties to ensure that our patients receive the care
                they need. Get to know our medical team and find the right
                specialist for your healthcare needs.
            </p>
        </section>
        <section class="doctors-list" id="doctor-list">

            <div class="doctor-card">
                <div class="doctor-image">
                    <img src="images/doctor1.jpg" alt="Dr. John Smith">
                </div>

                <div class="doctor-details">
                    <span class="doctor-number">DOCTOR 01</span>
                    <h3>Dr. John Smith</h3>
                    <h4>Cardiologist</h4>

                    <div class="doctor-info">
                        <p><strong>Experience:</strong> 12 Years</p>
                        <p><strong>Education:</strong> Doctor of Medicine, Cardiology</p>
                    </div>

                    <p class="doctor-description">
                        Dr. John Smith specializes in the diagnosis,
                        prevention, and treatment of heart-related conditions.
                        He is dedicated to helping patients maintain healthy
                        hearts through proper diagnosis, treatment plans,
                        and regular medical follow-ups.
                    </p>

                    <a href="login.php" class="book-doctor-btn">
                        Book Appointment
                    </a>
                </div>
            </div>

            <div class="doctor-card">
                <div class="doctor-image">
                    <img src="images/doctor2.jpg" alt="Dr. Sarah Johnson">
                </div>

                <div class="doctor-details">
                    <span class="doctor-number">DOCTOR 02</span>
                    <h3>Dr. Sarah Johnson</h3>
                    <h4>Pediatrician</h4>

                    <div class="doctor-info">
                        <p><strong>Experience:</strong> 9 Years</p>
                        <p><strong>Education:</strong> Doctor of Medicine, Pediatrics</p>
                    </div>

                    <p class="doctor-description">
                        Dr. Sarah Johnson focuses on the health and
                        development of infants, children, and adolescents.
                        She provides preventive healthcare, routine
                        examinations, and treatment for common childhood
                        illnesses while creating a comfortable environment
                        for young patients and their families.
                    </p>

                    <a href="login.php" class="book-doctor-btn">
                        Book Appointment
                    </a>
                </div>
            </div>

            <div class="doctor-card">
                <div class="doctor-image">
                    <img src="images/doctor3.jpg" alt="Dr. Michael Brown">
                </div>

                <div class="doctor-details">
                    <span class="doctor-number">DOCTOR 03</span>
                    <h3>Dr. Michael Brown</h3>
                    <h4>General Physician</h4>

                    <div class="doctor-info">
                        <p><strong>Experience:</strong> 10 Years</p>
                        <p><strong>Education:</strong> Doctor of Medicine, General Medicine</p>
                    </div>

                    <p class="doctor-description">
                        Dr. Michael Brown provides general medical
                        consultations, routine health examinations, and
                        diagnosis of common illnesses. He believes in
                        preventive healthcare and works closely with
                        patients to develop treatment plans that support
                        their overall well-being.
                    </p>

                    <a href="login.php" class="book-doctor-btn">
                        Book Appointment
                    </a>
                </div>
            </div>

            <div class="doctor-card">
                <div class="doctor-image">
                    <img src="images/doctor4.jpg" alt="Dr. Emily Wilson">
                </div>

                <div class="doctor-details">
                    <span class="doctor-number">DOCTOR 04</span>
                    <h3>Dr. Emily Wilson</h3>
                    <h4>Dermatologist</h4>

                    <div class="doctor-info">
                        <p><strong>Experience:</strong> 8 Years</p>
                        <p><strong>Education:</strong> Doctor of Medicine, Dermatology</p>
                    </div>

                    <p class="doctor-description">
                        Dr. Emily Wilson specializes in diagnosing and
                        treating conditions affecting the skin, hair, and
                        nails. She helps patients manage common skin
                        conditions and provides professional guidance on
                        maintaining healthy skin.
                    </p>

                    <a href="login.php" class="book-doctor-btn">
                        Book Appointment
                    </a>
                </div>
            </div>

            <div class="doctor-card">
                <div class="doctor-image">
                    <img src="images/doctor5.jpg" alt="Dr. David Anderson">
                </div>

                <div class="doctor-details">
                    <span class="doctor-number">DOCTOR 05</span>
                    <h3>Dr. David Anderson</h3>
                    <h4>Orthopedic Specialist</h4>

                    <div class="doctor-info">
                        <p><strong>Experience:</strong> 11 Years</p>
                        <p><strong>Education:</strong> Doctor of Medicine, Orthopedics</p>
                    </div>

                    <p class="doctor-description">
                        Dr. David Anderson specializes in conditions
                        affecting bones, joints, muscles, and the
                        musculoskeletal system. He helps patients manage
                        injuries and movement-related conditions through
                        proper assessment and appropriate treatment plans.
                    </p>

                    <a href="login.php" class="book-doctor-btn">
                        Book Appointment
                    </a>
                </div>
            </div>

        </section>

        <section class="doctors-cta">
            <h2>Ready to Take Care of Your Health?</h2>
            <p>
                Choose a specialist and schedule your appointment
                with our medical team.
            </p>
            <a href="register.php">Create Your Account</a>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
