
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$studentName = htmlspecialchars($_SESSION['student_name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=4">
</head>

<body>

<header class="main-header">
    <a href="index.php" class="logo">Study<span>Spot.</span></a>

    <nav>
        <a href="index.php">Home</a>
        <a href="spaces.php">Study Spaces</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php" class="nav-button">Logout</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<main class="dashboard-page">

    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-label">STUDENT DASHBOARD</span>

            <h1>Welcome back, <span><?php echo $studentName; ?></span>!</h1>

            <p>Your study journey starts here. Find your space, organize your bookings and stay focused on your goals.</p>

            <a href="spaces.php" class="hero-primary-button">
                Explore Study Spaces →
            </a>
        </div>

        <div class="dashboard-welcome-icon">📚</div>
    </section>

    <section class="dashboard-section">

        <div class="dashboard-heading">
            <span class="section-label">YOUR STUDY HUB</span>
            <h2>What would you like to do?</h2>
            <p>Everything you need to manage your study experience.</p>
        </div>

        <div class="dashboard-grid">

            <a href="spaces.php" class="dashboard-card">
                <div class="dashboard-card-icon purple-icon">📚</div>
                <h3>Study Spaces</h3>
                <p>Explore available rooms and find the perfect place to study.</p>
                <span>Explore spaces →</span>
            </a>

            <a href="booking.php" class="dashboard-card">
                <div class="dashboard-card-icon blue-icon">📅</div>
                <h3>Book a Space</h3>
                <p>Choose a study area and reserve your preferred time.</p>
                <span>Make a booking →</span>
            </a>

            <a href="my_bookings.php" class="dashboard-card">
                <div class="dashboard-card-icon orange-icon">🗓️</div>
                <h3>My Bookings</h3>
                <p>View, reschedule or cancel your study reservations.</p>
                <span>Manage bookings →</span>
            </a>

            <a href="contact.php" class="dashboard-card">
                <div class="dashboard-card-icon green-icon">💬</div>
                <h3>Contact Us</h3>
                <p>Have a question or need assistance? Send us a message.</p>
                <span>Get in touch →</span>
            </a>

        </div>
    </section>

    <section class="dashboard-bottom">
        <div>
            <h2>Make today a productive one.</h2>
            <p>A comfortable study space can help you stay focused and organized.</p>
        </div>

        <a href="spaces.php">Find Your Space →</a>
    </section>

</main>

<footer class="modern-footer">
    <div class="footer-logo">Study<span>Spot.</span></div>
    <p>Make room for focus.</p>

    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="spaces.php">Study Spaces</a>
        <a href="contact.php">Contact</a>
    </div>

    <p class="copyright">&copy; 2026 StudySpot. All Rights Reserved.</p>
</footer>

<script src="js/script.js?v=11"></script>

</body>
</html>
