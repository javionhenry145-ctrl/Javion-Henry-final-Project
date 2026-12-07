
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
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header>
    <div class="logo">StudySpot</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="features">

    <h2>Explore Our Study Spaces</h2>

    <p>Choose a comfortable place to focus and study.</p>

    <div class="feature-container">

        <div class="feature-card">
            <h3>📚 Library Study Area</h3>
            <p>A quiet environment for reading and studying.</p>
            <p><strong>Capacity:</strong> 20 Students</p>
            <a href="booking.php?space=Library" class="main-button">
                Book Now
            </a>
        </div>

        <div class="feature-card">
            <h3>💻 Computer Lab</h3>
            <p>A space with computers for research and assignments.</p>
            <p><strong>Capacity:</strong> 15 Students</p>
            <a href="booking.php?space=Computer%20Lab" class="main-button">
                Book Now
            </a>
        </div>

        <div class="feature-card">
            <h3>👥 Group Study Room</h3>
            <p>A comfortable area for group discussions.</p>
            <p><strong>Capacity:</strong> 10 Students</p>
            <a href="booking.php?space=Group%20Room" class="main-button">
                Book Now
            </a>
        </div>

        <div class="feature-card">
            <h3>🤫 Quiet Study Room</h3>
            <p>A peaceful space for individual study sessions.</p>
            <p><strong>Capacity:</strong> 8 Students</p>
            <a href="booking.php?space=Quiet%20Room" class="main-button">
                Book Now
            </a>
        </div>

    </div>

</section>

<footer>
    <p>&copy; 2026 StudySpot. All Rights Reserved.</p>
    <p>Make room for focus.</p>
</footer>

</body>
</html>
