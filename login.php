<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST["matric"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare($conn, "SELECT matric, name, password, role FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row["password"]) || $password === $row["password"]) {
            $_SESSION["matric"] = $row["matric"];
            $_SESSION["name"] = $row["name"];
            $_SESSION["role"] = $row["role"];
            header("Location: users.php");
            exit;
        }
    }
    $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <?php if ($error !== ""): ?>
        <p><?php echo $error; ?></p>
    <?php else: ?>
        <form method="POST" action="">
            <label>Matric: <input type="text" name="matric" required></label><br><br>
            <label>Password: <input type="password" name="password" required></label><br><br>
            <button type="submit">Login</button>
        </form>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php endif; ?>
</body>
</html>