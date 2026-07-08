<?php
/**
 * Database Configuration
 * Update these values according to your local MySQL setup (e.g. XAMPP/WAMP/Laragon)
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'doctor_appointment_system');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

// Start session globally
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
