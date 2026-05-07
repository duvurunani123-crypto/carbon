<?php
$host = 'localhost';
$username = 'root'; // XAMPP default username
$password = ''; // XAMPP default password is empty
$database = 'carbon_intensive_db';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();
?>