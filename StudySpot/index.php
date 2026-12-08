
<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudySpot | Make Room for Focus</title>

    <link rel="stylesheet" href="css/style.css?v=4">
</head>

<body>

<header class="main-header">
    <a href="index.php" class="logo">
        Study<span>Spot.</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="spaces.php">Study Spaces</a>
        <a href="contact.php">Contact</a>

        <?php if (isset($_SESSION['student_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="nav-button">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php" class="nav-button">Get Started</a>
        <?php endif; ?>

        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<main>

    <!-- HERO SECTION -->

    <section class="modern-hero">

        <div class="hero-background-circle circle-one"></div>
        <div class="hero-background-circle circle-two"></div>

        <div class="modern-hero-content">

            <div class="hero-label">
                ✦ YOUR SPACE. YOUR SUCCESS.
            </div>

            <h1>
                Make Room for
                <span>Better Learning.</span>
            </h1>

            <p>
                Discover comfortable study spaces, book your
                favourite spot and create the perfect environment
                to achieve your academic goals.
            </p>

            <div class="hero-actions">

                <a href="spaces.php" class="hero-primary-button">
                    Explore Study Spaces →
                </a>

                <a href="login.php" class="hero-secondary-button">
                    Student Login
                </a>

            </div>

            <div class="hero-benefits">
                <span>✓ Easy booking</span>
                <span>✓ Comfortable spaces</span>
                <span>✓ Student focused</span>
            </div>

        </div>

        <div class="hero-visual">

            <div class="visual-card">

                <div class="visual-card-top">
                    <span class="visual-dot"></span>
                    <span>YOUR STUDY JOURNEY</span>
                </div>

                <div class="visual-icon">📚</div>

                <h3>Find Your Focus</h3>

                <p>
                    Your perfect study environment
                    is just a booking away.
                </p>

                <div class="visual-progress">
                    <div></div>
                </div>

                <div class="visual-footer">
                    <span>StudySpot</span>
                    <span>Make room for focus.</span>
                </div>

            </div>

            <div class="floating-card">
                📅 Easy Space Booking
            </div>

        </div>

    </section>


    <!-- FEATURES SECTION -->

    <section class="modern-features">

        <div class="section-heading">
            <span class="section-label">WHY STUDYSPOT?</span>

            <h2>Everything You Need to<br>
                <span>Stay Focused.</span>
            </h2>

            <p>
                A simpler way to find and manage your
                perfect study environment.
            </p>
        </div>

        <div class="modern-feature-grid">

            <div class="modern-feature-card">
                <div class="feature-icon purple-icon">📚</div>

                <h3>Find Study Spaces</h3>

                <p>
                    Explore available study areas and
                    choose the space that suits you.
                </p>

                <a href="spaces.php">Explore spaces →</a>
            </div>


            <div class="modern-feature-card">
                <div class="feature-icon blue-icon">📅</div>

                <h3>Easy Reservations</h3>

                <p>
                    Reserve your preferred study space
                    using our simple booking system.
                </p>

                <a href="spaces.php">Book a space →</a>
            </div>


            <div class="modern-feature-card">
                <div class="feature-icon orange-icon">🎯</div>

                <h3>Stay Organized</h3>

                <p>
                    View, manage and organize your
                    upcoming study reservations.
                </p>

                <a href="login.php">Get started →</a>
            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="modern-cta">

        <div>
            <span>READY TO GET STARTED?</span>

            <h2>Your Next Great Study Session Starts Here.</h2>

            <p>
                Find your space, make your booking
                and get ready to focus.
            </p>
        </div>

        <a href="signup.php">
            Create Your Account →
        </a>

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

    <p class="copyright">
        &copy; 2026 StudySpot. All Rights Reserved.
    </p>

</footer>

<script src="js/script.js?v=11"></script>

</body>
</html>
