<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM attendance WHERE user_id=$user_id ORDER BY check_in DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d7d6e7);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 80%;
            max-width: 800px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #06944d;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #6c63ff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #574fd6;
        }

        .checkin {
            color: green;
            font-weight: bold;
        }

        .checkout {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Attendance Records</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Check In</th>
            <th>Check Out</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo date("d M Y", strtotime($row['check_in'])); ?></td>
            <td class="checkin"><?php echo date("h:i A", strtotime($row['check_in'])); ?></td>
            <td class="checkout">
                <?php 
                echo $row['check_out'] 
                    ? date("h:i A", strtotime($row['check_out'])) 
                    : "—"; 
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>