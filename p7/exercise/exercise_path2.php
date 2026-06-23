<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

function customErrorHandler($errno, $errstr, $errfile, $errline) {
$errorMessage = "[$errno] $errstr in $errfile on line $errline";
echo "<b>Error:</b> $errorMessage<br>"; error_log("[" . date("Y-m-d H:i:s") . "] $errorMessage\n", 3, "complex_error_log.txt");
$error_code = "E_" . $errno;
return true;
}

set_error_handler("customErrorHandler");

function customExceptionHandler($exception) {
$exceptionMessage = "Exception: " . $exception->getMessage();
echo "<b>Exception:</b> $exceptionMessage<br>";
error_log("[" . date("Y-m-d H:i:s") . "] $exceptionMessage\n", 3, "complex_error_log.txt");
}
set_exception_handler("customExceptionHandler");

echo "<h2>More Error Simulation</h2>";
echo "<h3>Array Key Error</h3>";
$user = ["username" => "Ali"];
echo $user["email"];
echo "<h3>File Read Error</h3>";
$content = file_get_contents("config/settings.txt");
echo "<h3>Invalid explode() Input</h3>";
$data = 12345;
$result = explode(",", $data);
echo "<h3>String Access as Array</h3>";
$name = "Ali";
echo $name["first"];
echo "<h3>Include Broken File</h3>";
include("broken_code.php");
echo "<h3>Manual Exception</h3>";
$password = "";
if (empty($password)) {
throw new Exception("Password cannot be empty during authentication.");
}
?>