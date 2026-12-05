<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}
require_once "db.php";

$matric = $_GET["matric"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $role = trim($_POST["role"]);

    if ($matric !== "" && $name !== "" && $role !== "") {
        $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, role = ? WHERE matric = ?");
        mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: users.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT matric, name, role FROM users WHERE matric = ?");
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form method="POST" action="">
        <label>Matric: <input type="text" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly></label><br><br>
        <label>Name: <input type="text" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required></label><br><br>
        <label>Access Level: <input type="text" name="role" value="<?php echo htmlspecialchars($user["role"]); ?>" required></label><br><br>
        <button type="submit">Update</button>
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>