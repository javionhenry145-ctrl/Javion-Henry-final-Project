
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$message = "";

// Cancel a booking
if (isset($_POST['cancel'])) {

    $booking_id = (int) $_POST['booking_id'];

    $sql = "UPDATE bookings
            SET status = 'Cancelled'
            WHERE id = ? AND student_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $booking_id, $student_id);
    mysqli_stmt_execute($stmt);

    $message = mysqli_stmt_affected_rows($stmt) > 0
        ? "Booking cancelled successfully."
        : "Booking could not be cancelled.";

    mysqli_stmt_close($stmt);
}

// Reschedule a booking
if (isset($_POST['reschedule'])) {

    $booking_id = (int) $_POST['booking_id'];
    $date = $_POST['booking_date'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    $sql = "SELECT space_name FROM bookings
            WHERE id = ? AND student_id = ?
            AND status = 'Confirmed'";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $booking_id, $student_id);
    mysqli_stmt_execute($stmt);

    $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$booking) {
        $message = "Booking not found.";

    } elseif ($date < date('Y-m-d') || $start >= $end) {
        $message = "Please enter a valid date and time.";

    } else {

        $space = $booking['space_name'];

        $check = mysqli_prepare($conn,
            "SELECT id FROM bookings
             WHERE space_name = ?
             AND booking_date = ?
             AND status = 'Confirmed'
             AND start_time < ?
             AND end_time > ?
             AND id != ?"
        );

        mysqli_stmt_bind_param(
            $check, "ssssi",
            $space, $date, $end, $start, $booking_id
        );

        mysqli_stmt_execute($check);
        $conflicts = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($conflicts) > 0) {
            $message = "That time is already booked.";

        } else {

            $update = mysqli_prepare($conn,
                "UPDATE bookings
                 SET booking_date = ?, start_time = ?, end_time = ?
                 WHERE id = ? AND student_id = ?
                 AND status = 'Confirmed'"
            );

            mysqli_stmt_bind_param(
                $update, "sssii",
                $date, $start, $end, $booking_id, $student_id
            );

            if (mysqli_stmt_execute($update)) {
                $message = "Booking rescheduled successfully!";
            } else {
                $message = "Unable to reschedule booking.";
            }

            mysqli_stmt_close($update);
        }

        mysqli_stmt_close($check);
    }
}

// Get student bookings
$sql = "SELECT * FROM bookings
        WHERE student_id = ?
        ORDER BY booking_date DESC, start_time DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$bookings = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header>
    <div class="logo">StudySpot</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="spaces.php">Study Spaces</a>
        <a href="logout.php">Logout</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<section class="features">

    <h2>My Bookings</h2>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if (mysqli_num_rows($bookings) > 0): ?>

        <div class="feature-container">

            <?php while ($row = mysqli_fetch_assoc($bookings)): ?>

                <div class="feature-card">

                    <h3><?php echo htmlspecialchars($row['space_name']); ?></h3>

                    <p><strong>Date:</strong>
                        <?php echo htmlspecialchars($row['booking_date']); ?>
                    </p>

                    <p><strong>Start:</strong>
                        <?php echo htmlspecialchars($row['start_time']); ?>
                    </p>

                    <p><strong>End:</strong>
                        <?php echo htmlspecialchars($row['end_time']); ?>
                    </p>

                    <p><strong>Status:</strong>
                        <?php echo htmlspecialchars($row['status']); ?>
                    </p>

                    <?php if ($row['status'] == 'Confirmed'): ?>

                        <form method="POST" action="my_bookings.php" class="signup-form">

                            <input type="hidden" name="booking_id"
                                   value="<?php echo $row['id']; ?>">

                            <label>New Date</label>
                            <input type="date" name="booking_date"
                                   min="<?php echo date('Y-m-d'); ?>" required>

                            <label>New Start Time</label>
                            <input type="time" name="start_time" required>

                            <label>New End Time</label>
                            <input type="time" name="end_time" required>

                            <button type="submit" name="reschedule">
                                Reschedule
                            </button>

                        </form>

                        <form method="POST" action="my_bookings.php">

                            <input type="hidden" name="booking_id"
                                   value="<?php echo $row['id']; ?>">

                            <button type="submit" name="cancel"
                                    onclick="return confirm('Are you sure you want to cancel this booking?')">
                                Cancel Booking
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p>You have no bookings yet.</p>

        <a href="spaces.php" class="main-button">
            Explore Study Spaces
        </a>

    <?php endif; ?>

</section>

<footer>
    <p>&copy; 2026 StudySpot. All Rights Reserved.</p>
    <p>Make room for focus.</p>
</footer>

<script src="js/script.js?v=11"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
