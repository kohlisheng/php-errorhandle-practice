<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
function logDBError($error_code, $error_message) {
require('database.php');
$error_time = date("Y-m-d H:i:s");
$sql = "INSERT INTO error_logs (error_code, error_message, error_time) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $error_code, $error_message, $error_time);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
}
mysqli_close($con);
}
$maxAttempts = 3;
$attempt = 0;
$connected = false;
$host = "localhost";
$user = "root";
$password = "";
$dbname = "practical7";
$simulateFailures = true; // Enable or disable failure simulation
$simulateFailureAttempts = 2; // Number of attempts that should fail before success
while ($attempt < $maxAttempts && !$connected) {
$attempt++;
echo "<p>Attempt $attempt: Trying to connect to the database...</p>";
if ($simulateFailures && $attempt < $simulateFailureAttempts) {
$con = false;
echo "<p style='color:red;'>Simulated failure on attempt $attempt.</p>";
} else {
$con = mysqli_connect($host, $user, $password, $dbname);
}
if (!$con) {
echo "<p style='color:red;'>Connection attempt $attempt failed.</p>";
sleep(1);
} else {
echo "<p style='color:green;'>Connected successfully on attempt $attempt.</p>";
$connected = true;
}
}
if (!$connected) {
$error_code = "E_DB_CONN_FAIL";
$error_message = "Critical Error: Failed to connect to the database after $maxAttempts attempts.";
echo "<p style='color:red;'>$error_message</p>";
logDBError($error_code, $error_message);
} else {
echo "<p>Database operations can continue here.</p>";
mysqli_close($con);
}
echo "<p>End of database retry simulation.</p>";
?>