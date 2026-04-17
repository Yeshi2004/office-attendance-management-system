<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'db.php';
?>
<?php
include 'db.php';

// fetch users
$users = $conn->query("SELECT * FROM users");
?>


<!DOCTYPE html>
<html>
<head>
    <title>Attendance Grid</title>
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
            color: #333;
            margin-bottom: 20px;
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

        input[type="checkbox"] {
            transform: scale(1.2);
            cursor: pointer;
        }

        button {
            margin-top: 20px;
            padding: 12px 25px;
            border: none;
            background: #6c63ff;
            color: white;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #574fd6;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📅 March Attendance</h2>

    <form method="POST" action="save_attendance.php">
        <table>
            <tr>
                <th>Name</th>
                <?php for ($d = 1; $d <= 31; $d++) { ?>
                    <th><?php echo $d; ?></th>
                <?php } ?>
            </tr>

            <?php while ($row = $users->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['username']; ?></td>

                <?php for ($d = 1; $d <= 31; $d++) { ?>
                    <td>
                        <input type="checkbox" 
                        name="attendance[<?php echo $row['id']; ?>][<?php echo $d; ?>]">
                    </td>
                <?php } ?>
            </tr>
            <?php } ?>
        </table>

        <button type="submit">💾 Save Attendance</button>
    </form>
</div>

</body>
</html>