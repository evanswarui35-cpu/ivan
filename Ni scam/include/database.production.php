<?php

$host = "localhost";
$username = "ktkqsiet_NISCAM";
$password = "PUT_YOUR_NEW_PASSWORD_HERE";
$database = "ktkqsiet_NISCAM";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    error_log("Production database connection failed.");
    die("Service temporarily unavailable.");
}

$conn->set_charset("utf8mb4");

?>