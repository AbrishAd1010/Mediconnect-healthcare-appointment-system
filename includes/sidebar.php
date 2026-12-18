
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="sidebar-logo">
        <a href="dashboard.php">MediConnect</a>
    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php"
           class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="book-appointment.php"
           class="<?= $currentPage == 'book-appointment.php' ? 'active' : '' ?>">
            Book Appointment
        </a>

        <a href="my-appointments.php"
           class="<?= $currentPage == 'my-appointments.php' ? 'active' : '' ?>">
            My Appointments
        </a>

        <a href="appointment-history.php"
           class="<?= $currentPage == 'appointment-history.php' ? 'active' : '' ?>">
            Appointment History
        </a>

        <a href="profile.php"
           class="<?= $currentPage == 'profile.php' ? 'active' : '' ?>">
            My Profile
        </a>

    </nav>

    <a href="logout.php" class="logout-link">Logout</a>

</aside>
