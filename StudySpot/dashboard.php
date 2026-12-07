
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
    <title>Dashboard | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header>
    <div class="logo">StudySpot</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="spaces.php">Study Spaces</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="features">

    <h2>Welcome to StudySpot!</h2>

    <h3>
        Hello, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!
    </h3>

    <p>Welcome to your student dashboard.</p>

    <br>

    <a href="spaces.php" class="main-button">
        Explore Study Spaces
    </a>

</section>

</body>
</html>
