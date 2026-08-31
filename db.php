<?php
$host = "127.0.0.1";
$user = "root";      // default for XAMPP
$pass = "";          // leave empty if no password
$dbname = "fuel";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
