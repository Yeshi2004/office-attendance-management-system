<?php
session_start();
include 'db.php';

// only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    $conn->query("INSERT INTO users (username, password, role) 
                  VALUES ('$user', '$pass', '$role')");

    $success = "User Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,  #d7d6e7);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 320px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input, select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #6c63ff;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #6c63ff;
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #574fd6;
        }

        .success {
            color: green;
            font-size: 14px;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: white;
            background: #ff4d4d;
            padding: 8px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .back:hover {
            background: #e60000;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>➕ Add User</h2>

    <?php if ($success != "") { ?>
        <p class="success"><?php echo $success; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Add User</button>
    </form>

    <a href="dashboard.php" class="back">⬅ Back</a>
</div>

</body>
</html>