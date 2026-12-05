<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}
require_once "db.php";

$result = mysqli_query($conn, "SELECT matric, name, role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List</title>
</head>
<body>
    <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong> | <a href="logout.php">Logout</a></p>
    <table border="1" cellpadding="6">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row["matric"]); ?></td>
            <td><?php echo htmlspecialchars($row["name"]); ?></td>
            <td><?php echo htmlspecialchars($row["role"]); ?></td>
            <td>
                <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a> |
                <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" onclick="return confirm('Delete this user?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>