<?php
session_start();
include 'db.php';

// Get the administrator password from Render
$admin_password = getenv("STUDYSPOT_ADMIN_PASSWORD");

if (!$admin_password) {
    $admin_password = "";
}

if (!isset($_SESSION['is_admin'])) {

    if (isset($_POST['admin_login'])) {

        if ($admin_password !== "" &&
            hash_equals($admin_password, $_POST['admin_password'])) {
            session_regenerate_id(true);
            $_SESSION['is_admin'] = true;

            header("Location: admin_messages.php");
            exit();

        } else {
            $error = "Incorrect administrator password.";
        }
    }
}

if (isset($_POST['admin_logout'])) {
    unset($_SESSION['is_admin']);
    header("Location: admin_messages.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Inbox | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header>
    <div class="logo">StudySpot Admin</div>
    <nav>
        <a href="index.php">Website</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<section class="features">

<?php if (!isset($_SESSION['is_admin'])): ?>

    <h2>Administrator Login</h2>

    <?php if (isset($error)): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" class="signup-form">

        <label>Administrator Password</label>

        <input type="password"
               name="admin_password"
               required>

        <button type="submit" name="admin_login">
            Login
        </button>

    </form>

<?php else: ?>

    <h2>Student Messages</h2>

    <form method="POST">
        <button type="submit" name="admin_logout">
            Administrator Logout
        </button>
    </form>

    <?php
    $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    ?>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <div class="feature-container">

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

            <div class="feature-card">

                <h3>
                    <?php echo htmlspecialchars($row['subject']); ?>
                </h3>

                <p><strong>Student:</strong>
                    <?php echo htmlspecialchars($row['name']); ?>
                </p>

                <p><strong>Email:</strong>
                    <?php echo htmlspecialchars($row['email']); ?>
                </p>

                <p><strong>Message:</strong></p>

                <p>
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                </p>

                <p><strong>Received:</strong>
                    <?php echo htmlspecialchars($row['created_at']); ?>
                </p>

            </div>

        <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p>No messages have been received yet.</p>

    <?php endif; ?>

<?php endif; ?>

</section>

<script src="js/script.js?v=11"></script>

</body>
</html>
