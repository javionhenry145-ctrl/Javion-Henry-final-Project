
<?php

// Detect whether the website is running locally or online
$isLocal = ($_SERVER['HTTP_HOST'] ?? '') === 'localhost'
        || ($_SERVER['HTTP_HOST'] ?? '') === '127.0.0.1';

if ($isLocal) {

    // Local XAMPP database
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "studyspot_db";
    $port = 3306;

} else {

    // Online Aiven database
    $host = getenv("DB_HOST");
    $username = getenv("DB_USER");
    $password = getenv("DB_PASSWORD");
    $database = getenv("DB_NAME");
    $port = (int) getenv("DB_PORT");

}

$conn = mysqli_init();

if (!$conn) {
    die("Database initialization failed.");
}

// Require SSL when connecting to Aiven
if (!$isLocal) {
    mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);
}

if (!mysqli_real_connect(
    $conn,
    $host,
    $username,
    $password,
    $database,
    $port,
    NULL,
    $isLocal ? 0 : MYSQLI_CLIENT_SSL
)) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed. Please try again later.");
}

?>
