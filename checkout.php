<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$sql = "UPDATE attendance 
        SET check_out = NOW() 
        WHERE user_id = $user_id 
        AND check_out IS NULL 
        ORDER BY id DESC LIMIT 1";

if ($conn->query($sql)) {
    echo "Checked Out Successfully!";
} else {
    echo "Error!";
}
?>
<a href="dashboard.php">Back</a>