<?php
$host = "localhost";
$user = "root";
$password = ""; // default XAMPP password is empty
$database = "library_db"; // no spaces

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
