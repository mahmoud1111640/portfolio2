<?php
// Database Configuration for Mashwarak Project
// This file handles the database connection

// Database credentials
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '0000');
define('DB_NAME', 'mshwarak');

// Try to connect to database
function getDBConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8 for Arabic support
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Function to close database connection
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
