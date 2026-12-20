<?php
// Copy this file to conn.php and fill in your own database details.
$servername = "localhost";
$username = "DB_USER";
$password = "DB_PASSWORD";
$dbname = "DB_NAME";

// Do not show mysqli errors to visitors.
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  error_log('DB connection failed: ' . $conn->connect_error);
  http_response_code(500);
  die('ফলাফল এখন দেখানো যাচ্ছে না। কিছুক্ষণ পরে চেষ্টা করুন।');
}

// Set charset for unicode problem solve
$conn->set_charset("utf8mb4");
