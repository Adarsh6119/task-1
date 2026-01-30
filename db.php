<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "car_enquiry";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Database connection failed");
}
?>
