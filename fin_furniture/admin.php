<?php
include 'db.php'; // Database connection

// Fetch users from database
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background-color: #35424a;
            color: white;
        }

        button {
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
        }

        .edit {
            background-color: #4CAF50;
            color: white;
            border: none;
        }

        .delete {
            background-color: #f44336;
            color: white;
            border: none;
        }
    </style>
</head>

<body>
    <h1>Admin Dashboard - Manage Users</h1>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>username</th>
                <th>email</th>

                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?php echo $row['id']; ?>
                </td>
                <td>
                    <?php echo $row['username']; ?>
                </td>
                <td>
                    <?php echo $row['email']; ?>
                </td>

                <td>
                    <a href="edit_user.php?id=<?php echo $row['id']; ?>">
                        <button class="edit">Edit</button>
                    </a>
                    <a href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">
                        <button class="delete">Delete</button>
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>

</html>