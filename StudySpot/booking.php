
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$spaces = [
    "Library",
    "Computer Lab",
    "Group Room",
    "Quiet Room"
];

$selected_space = $_GET['space'] ?? 'Library';

if (!in_array($selected_space, $spaces)) {
    $selected_space = 'Library';
}

$message = "";

if (isset($_POST['book'])) {

    $space = $_POST['space'];
    $date = $_POST['booking_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];
    $student_id = $_SESSION['student_id'];

    if (!in_array($space, $spaces)) {
        $message = "Invalid study space selected.";

    } elseif ($date < date('Y-m-d')) {
        $message = "Please select a future date.";

    } elseif ($start >= $end) {
        $message = "End time must be later than start time.";

    } else {

        $check = mysqli_prepare($conn,
            "SELECT id FROM bookings
             WHERE space_name = ?
             AND booking_date = ?
             AND status != 'Cancelled'
             AND start_time < ?
             AND end_time > ?"
        );

        mysqli_stmt_bind_param(
            $check, "ssss",
            $space, $date, $end, $start
        );

        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $message = "Sorry! This study space is already booked at that time.";

        } else {

            $insert = mysqli_prepare($conn,
                "INSERT INTO bookings
                (student_id, space_name, booking_date, start_time, end_time)
                VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insert, "issss",
                $student_id, $space, $date, $start, $end
            );

            if (mysqli_stmt_execute($insert)) {
                $message = "Your study space has been booked successfully!";
            } else {
                $message = "Booking failed. Please try again.";
            }

            mysqli_stmt_close($insert);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Space | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header>
    <div class="logo">StudySpot</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="spaces.php">Study Spaces</a>
        <a href="my_bookings.php">My Bookings</a>
        <a href="logout.php">Logout</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<section class="features">

    <h2>Book Your Study Space</h2>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="booking.php" method="POST" class="signup-form">

        <label>Select Study Space</label>

        <select name="space" required>
            <?php foreach ($spaces as $space): ?>
                <option value="<?php echo htmlspecialchars($space); ?>"
                    <?php echo ($selected_space == $space) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($space); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Booking Date</label>
        <input type="date" name="booking_date"
               min="<?php echo date('Y-m-d'); ?>" required>

        <label>Start Time</label>
        <input type="time" name="start_time" required>

        <label>End Time</label>
        <input type="time" name="end_time" required>

        <button type="submit" name="book">
            Confirm Booking
        </button>

    </form>

</section>

<footer>
    <p>&copy; 2026 StudySpot. All Rights Reserved.</p>
    <p>Make room for focus.</p>
</footer>

<script src="js/script.js?v=11"></script>

</body>
</html>
