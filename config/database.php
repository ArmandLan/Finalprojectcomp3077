<?php
// Database configuration for nyemazi_SoleMate


define('DB_HOST', 'localhost');
define('DB_USER', 'nyemazi_SoleMate');
define('DB_PASS', 'admin25264!');  // 
define('DB_NAME', 'nyemazi_SoleMate');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// For secure password storage (create a new file outside public_html)
// Move this config to: /home/nyemazi/private/db_config.php
?>