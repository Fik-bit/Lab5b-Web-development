<?php
require_once "auth.php";
require_once "db.php";

$result = $conn->query("SELECT matric, name, role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
</head>
<body>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION["user_name"]); ?></strong> | <a href="logout.php">Logout</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["role"]); ?></td>
                    <td>
                        <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a>
                        <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" onclick="return confirm('Delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>