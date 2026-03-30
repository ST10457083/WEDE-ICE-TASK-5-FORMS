<?php
include 'db.php';

// FIXED INPUT
$username = "Hlompho";
$password = "MYMOM@1986";

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        echo "Login successful for Hlompho!";
    } else {
        echo "Incorrect password!";
    }
} else {
    echo "User not found!";
}
?>