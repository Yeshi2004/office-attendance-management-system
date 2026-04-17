<?php
include 'db.php';

if (isset($_POST['attendance'])) {
    foreach ($_POST['attendance'] as $user_id => $days) {
        foreach ($days as $day => $value) {

            $date = "2026-03-" . str_pad($day, 2, "0", STR_PAD_LEFT);

            $conn->query("INSERT INTO attendance (user_id, check_in)
                          VALUES ('$user_id', '$date')
                          ON DUPLICATE KEY UPDATE check_in='$date'");
        }
    }
}

echo "Attendance Saved!";
?>
<a href="attendance_grid.php">Back</a>