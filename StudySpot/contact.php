
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['send'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $content = trim($_POST['message']);

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL)
        && $subject && $content) {

        $sql = "INSERT INTO contact_messages
                (student_id, name, email, subject, message)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "issss",
            $_SESSION['student_id'],
            $name, $email, $subject, $content
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Your message has been sent successfully!";
        } else {
            $message = "Unable to send your message.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Please enter valid information in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | StudySpot</title>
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

    <h2>Contact Us</h2>

    <p>Have a question? Send us a message.</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" class="signup-form">

        <label>Full Name</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($_SESSION['student_name']); ?>"
               required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Message</label>
        <textarea name="message" rows="5"
                  style="width:100%; padding:12px;"
                  required></textarea>

        <button type="submit" name="send">
            Send Message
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
