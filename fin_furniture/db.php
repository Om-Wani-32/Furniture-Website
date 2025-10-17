<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fin_furniture";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
