<?php
// php connectin to a database
$servername = "localhost";
$username = "root";
$password = "admin";
$dbname = "school_db";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 



?>