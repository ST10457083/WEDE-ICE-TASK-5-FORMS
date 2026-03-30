<?php
$conn = new mysqli("localhost", "root", "", "password_hashing_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>