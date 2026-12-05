<?php
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $password = $_POST["password"];
    $role = $_POST["role"];

    if ($matric !== "" && $name !== "" && $password !== "" && $role !== "") {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $hashedPassword, $role);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $message = "Error: Matric may already exist.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Please complete all fields and select a role.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <?php if ($message !== ""): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Matric: <input type="text" name="matric" required></label><br><br>
        <label>Name: <input type="text" name="name" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <label>Role:
            <select name="role" required>
                <option value="">Please select</option>
                <option value="lecturer">lecturer</option>
                <option value="student">student</option>
            </select>
        </label><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>