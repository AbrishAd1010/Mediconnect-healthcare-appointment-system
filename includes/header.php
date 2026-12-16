
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header class="header">
    <nav class="navbar">

        <a href="index.php" class="logo">
            <span class="logo-icon">✚</span>
            MediConnect
        </a>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="about.php" class="<?= $currentPage == 'about.php' ? 'active' : '' ?>">About</a></li>
            <li><a href="doctors.php" class="<?= $currentPage == 'doctors.php' ? 'active' : '' ?>">Doctors</a></li>
            <li><a href="contact.php" class="<?= $currentPage == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        </div>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">
            ☰
        </button>

    </nav>
</header>
