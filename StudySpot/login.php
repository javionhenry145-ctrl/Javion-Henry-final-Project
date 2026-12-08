
<?php
session_start();
include 'db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $student = mysqli_fetch_assoc($result);

        if (password_verify($password, $student['password'])) {

            session_regenerate_id(true);

            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['fullname'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect email or password.";
        }

    } else {
        $message = "Incorrect email or password.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | StudySpot</title>

    <link rel="stylesheet" href="css/style.css?v=5">
</head>

<body class="auth-page">

<header class="auth-header">
    <a href="index.php" class="logo">
        Study<span>Spot.</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="signup.php">Create Account</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<main class="auth-main">

    <div class="auth-decoration decoration-one"></div>
    <div class="auth-decoration decoration-two"></div>

    <section class="auth-card">

        <div class="auth-icon">📚</div>

        <span class="auth-label">WELCOME BACK</span>

        <h1>Good to see you!</h1>

        <p class="auth-description">
            Sign in to your StudySpot account
            and get back to your learning journey.
        </p>

        <?php if ($message != ""): ?>
            <div class="auth-error">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="auth-form">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
                autocomplete="email"
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >

            <button type="submit" name="login">
                Sign In →
            </button>

        </form>

        <div class="auth-divider">
            <span>NEW TO STUDYSPOT?</span>
        </div>

        <p class="auth-switch">
            Don't have an account?
            <a href="signup.php">Create one here</a>
        </p>

        <a href="index.php" class="auth-back">
            ← Back to homepage
        </a>

    </section>

</main>

<footer class="auth-footer">
    © 2026 StudySpot. Make room for focus.
</footer>

<script src="js/script.js?v=11"></script>

</body>
</html>
