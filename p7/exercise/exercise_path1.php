<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

function customErrorHandler($errno, $errstr, $errfile, $errline) {
$errorMessage = "[$errno] $errstr in $errfile on line $errline";
echo "<b>Error:</b> $errorMessage<br>"; error_log("[" . date("Y-m-d H:i:s") . "] $errorMessage\n", 3, "custom_error_log.txt");
$error_code = "E_" . $errno;
return true;
}

set_error_handler("customErrorHandler");

function customExceptionHandler($exception) {
$exceptionMessage = "Exception: " . $exception->getMessage();
echo "<b>Exception:</b> $exceptionMessage<br>";
error_log("[" . date("Y-m-d H:i:s") . "] $exceptionMessage\n", 3, "custom_error_log.txt");
}
set_exception_handler("customExceptionHandler");

$totalAmount = 1;
$array = ['1'];
function calculateResult(){
    echo "1";
}

$y = $totalAmount;
echo $array ['0'];
calculateResult();
$result = 100 / 5;

?>