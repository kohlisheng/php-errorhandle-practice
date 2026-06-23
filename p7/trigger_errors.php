<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require('database.php');

$undefined_variable = 'Hello World';
echo "Undefined variable test: " . $undefined_variable . "<br>";

echo "Division by zero test: ";
$result = 100 / 5;
echo $result . "<br>";

$bad_query = "INSERT INTO error_logs (error_code, error_message, error_time)
VALUES ('E_TEST', 'Testing malformed query', '2025-01-01 00:00:00')";
mysqli_query($con, $bad_query) or die("MySQL Error: " . mysqli_error($con));

mysqli_close($con);
echo "End of script.";
?>