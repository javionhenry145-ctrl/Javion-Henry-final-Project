
<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students (fullname, email, password)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $fullname,
            $email,
            $hashed_password
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Account created successfully! You can now log in.";
        } elseif (mysqli_errno($conn) == 1062) {
            $message = "This email address is already registered.";
        } else {
            $message = "Something went wrong. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | StudySpot</title>
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>

<header>
    <div class="logo">StudySpot</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <button type="button" class="theme-toggle" id="themeToggle">
            🌙 Dark Mode
        </button>
    </nav>
</header>

<section class="features">

    <h2>Create Your StudySpot Account</h2>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form action="signup.php" method="POST" class="signup-form">

        <label>Full Name</label>
        <input
            type="text"
            name="fullname"
            placeholder="Enter your full name"
            required
        >

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Create a password"
            minlength="8"
            required
        >

        <button type="submit" name="register">
            Create Account
        </button>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </form>

</section>

<script src="js/script.js?v=11"></script>

</body>
</html>
