
<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Spaces | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=5">
</head>

<body class="spaces-page">

<header class="main-header">
    <div class="logo">Study<span>Spot.</span></div>

    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<main class="spaces-main">

    <section class="spaces-heading">
        <span class="spaces-label">FIND YOUR PERFECT SPOT</span>

        <h1>Explore Our Study Spaces</h1>

        <p>
            Whether you're studying alone or working with a group,
            find a comfortable space to help you focus.
        </p>
    </section>

    <section class="spaces-grid">

        <article class="space-card">
            <div class="space-icon purple-space">📚</div>
            <span class="space-tag">QUIET ENVIRONMENT</span>
            <h2>Library Study Area</h2>
            <p>A peaceful environment for reading, researching and getting your assignments done.</p>

            <div class="space-capacity">
                <span>👥 Capacity</span>
                <strong>20 Students</strong>
            </div>

            <a href="booking.php?space=Library" class="space-book-button">
                Book This Space <span>→</span>
            </a>
        </article>

        <article class="space-card">
            <div class="space-icon blue-space">💻</div>
            <span class="space-tag">TECHNOLOGY AVAILABLE</span>
            <h2>Computer Lab</h2>
            <p>A useful space with computers for research, online learning and assignments.</p>

            <div class="space-capacity">
                <span>👥 Capacity</span>
                <strong>15 Students</strong>
            </div>

            <a href="booking.php?space=Computer%20Lab" class="space-book-button">
                Book This Space <span>→</span>
            </a>
        </article>

        <article class="space-card">
            <div class="space-icon orange-space">👥</div>
            <span class="space-tag">TEAMWORK FRIENDLY</span>
            <h2>Group Study Room</h2>
            <p>A comfortable area for group discussions, teamwork and shared projects.</p>

            <div class="space-capacity">
                <span>👥 Capacity</span>
                <strong>10 Students</strong>
            </div>

            <a href="booking.php?space=Group%20Room" class="space-book-button">
                Book This Space <span>→</span>
            </a>
        </article>

        <article class="space-card">
            <div class="space-icon green-space">🤫</div>
            <span class="space-tag">INDIVIDUAL STUDY</span>
            <h2>Quiet Study Room</h2>
            <p>A calm space for individual study sessions, reading and focused work.</p>

            <div class="space-capacity">
                <span>👥 Capacity</span>
                <strong>8 Students</strong>
            </div>

            <a href="booking.php?space=Quiet%20Room" class="space-book-button">
                Book This Space <span>→</span>
            </a>
        </article>

    </section>

    <section class="spaces-bottom">
        <h2>Ready to get focused?</h2>
        <p>Choose your space and make time for what matters.</p>
        <a href="my_bookings.php">View My Bookings →</a>
    </section>

</main>

<footer class="modern-footer">
    <div class="footer-logo">Study<span>Spot.</span></div>
    <p>Make room for focus.</p>
    <p class="copyright">&copy; 2026 StudySpot. All Rights Reserved.</p>
</footer>

<script src="js/script.js?v=11"></script>

</body>
</html>
    