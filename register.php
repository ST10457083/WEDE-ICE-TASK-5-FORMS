<?php
include 'db.php';


$username = "Hlompho";
$password = "MYMOM@1986";


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashedPassword')";

if ($conn->query($sql) === TRUE) {
    echo "User Hlompho registered successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>