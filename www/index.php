<?php
$connection = require_once './connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT id, username, password FROM users";
            $result = mysqli_query($connection, $query);
            $row = mysqli_fetch_assoc($result);
            while ($row) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>" . $row['password'] . "</td>";
                echo "</tr>";
                $row = mysqli_fetch_assoc($result);
            }
            mysqli_close($connection);
            ?>
        </tbody>
    </table>
</body>
</html>