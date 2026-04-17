<?php
session_start();
include 'db.php';

// Check if user logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Insert check-in
$sql = "INSERT INTO attendance (user_id, check_in) VALUES ('$user_id', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "Checked In Successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>

<a href="dashboard.php">Back</a>