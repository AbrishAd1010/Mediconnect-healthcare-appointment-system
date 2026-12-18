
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

        <a href="appointments.php"
           class="<?= $currentPage == 'appointments.php' ? 'active' : '' ?>">
            Appointments
        </a>

        <a href="appointments-history.php"
           class="<?= $currentPage == 'appointment-history.php' ? 'active' : '' ?>">
            Appointment History
        </a>

        <a href="my-schedule.php"
           class="<?= $currentPage == 'my-schedule.php' ? 'active' : '' ?>">
            My Schedule
        </a>

        <a href="profile.php"
           class="<?= $currentPage == 'profile.php' ? 'active' : '' ?>">
            My Profile
        </a>

    </nav>

    <a href="logout.php" class="logout-link">Logout</a>

</aside>
