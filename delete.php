<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}
require_once "db.php";

$matric = $_GET["matric"] ?? "";

if ($matric !== "") {
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE matric = ?");
    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: users.php");
exit;