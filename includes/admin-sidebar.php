
<?php

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="sidebar-logo">
        <a href="dashboard.php">MediConnect</a>
    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="doctors.php" class="<?= $currentPage == 'doctors.php' ? 'active' : '' ?>">
            Doctors
        </a>

        <a href="patients.php" class="<?= $currentPage == 'patients.php' ? 'active' : '' ?>">
            Patients
        </a>

        <a href="appointments.php" class="<?= $currentPage == 'appointments.php' ? 'active' : '' ?>">
            Appointments
        </a>
        <a href="messages.php" class="<?= $currentPage == 'messagess.php' ? 'active' : '' ?>">
            Messages
        </a>

        <a href="profile.php" class="<?= $currentPage == 'profile.php' ? 'active' : '' ?>">
            My Profile
        </a>

    </nav>

    <a href="logout.php" class="logout-link">Logout</a>

</aside>
