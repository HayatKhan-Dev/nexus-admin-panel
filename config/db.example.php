
<?php

// ==========================================
// NEXUS ADMIN DATABASE CONFIGURATION
// ==========================================

$host = "localhost";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";
$database = "admin_panel_db";
$port = 3307;


// ==========================================
// DATABASE CONNECTION
// ==========================================

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database,
    $port
);

if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Unable to connect to the database. Please check your configuration.");
}

// Set database character encoding
mysqli_set_charset($conn, "utf8mb4");

?>
