<?php

$host = "172.25.208.1";
$username = "student_app";
$password = "Aishaish06";
$database = "student_management";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

echo "";

?>