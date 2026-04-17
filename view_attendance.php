<?php
include 'db.php';

$users = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance View</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d7d6e7);
            padding: 20px;
            text-align: center;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow-x: auto;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        table {
            border-collapse: collapse;
            margin: auto;
            min-width: 900px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #06944d;
            color: white;
            position: sticky;
            top: 0;
        }

        td:first-child, th:first-child {
            position: sticky;
            left: 0;
            background: #06944d;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .present {
            background: #4CAF50;
            color: white;
            font-weight: bold;
            border-radius: 4px;
        }

        .absent {
            color: #aaa;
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
    </style>
</head>
<body>

<div class="container">
    <h2>📅 March Attendance (View)</h2>

    <table>
        <tr>
            <th>Name</th>
            <?php for ($d=1; $d<=31; $d++) echo "<th>$d</th>"; ?>
        </tr>

        <?php while ($user = $users->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $user['username']; ?></td>

            <?php
            for ($d=1; $d<=31; $d++) {
                $date = "2026-03-" . str_pad($d,2,"0",STR_PAD_LEFT);

                $check = $conn->query("SELECT * FROM attendance 
                                       WHERE user_id={$user['id']} 
                                       AND DATE(check_in)='$date'");

                if ($check->num_rows > 0) {
                    echo "<td class='present'>✔</td>";
                } else {
                    echo "<td class='absent'>—</td>";
                }
            }
            ?>
        </tr>
        <?php } ?>

    </table>

    <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>