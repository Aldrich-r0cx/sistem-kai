<?php
$host = "localhost";
$db   = "railway_booking";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database failed: " . $conn->connect_error);
}
?>