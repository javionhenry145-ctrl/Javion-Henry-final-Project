
<?php
include 'db.php';
echo "Database connected successfully!";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySpot | Make Room for Focus</title>
   <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>

    <header>
        <div class="logo">StudySpot</div>

        <nav>
            <a href="index.php">Home</a>
            <a href="spaces.php">Study Spaces</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>
            <a href="signup.php" class="nav-button">Sign Up</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Find Your Perfect Study Space</h1>

            <p>
                A comfortable place to study, focus and achieve
                your academic goals.
            </p>

            <a href="spaces.php" class="main-button">
                Explore Study Spaces
            </a>
        </div>
    </section>

    <section class="features">
        <h2>Why Choose StudySpot?</h2>

        <div class="feature-container">

            <div class="feature-card">
                <h3>📚 Study Spaces</h3>
                <p>Find comfortable places to study and concentrate.</p>
            </div>

            <div class="feature-card">
                <h3>📅 Easy Booking</h3>
                <p>Book your preferred study space with ease.</p>
            </div>

            <div class="feature-card">
                <h3>🎯 Stay Focused</h3>
                <p>Create a better environment for learning.</p>
            </div>

        </div>
    </section>

    <footer>
        <p>&copy; 2026 StudySpot. All Rights Reserved.</p>
        <p>Make room for focus.</p>
    </footer>

    <script src="js/script.js"></script>

</body>
</html>
