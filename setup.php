<?php
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS Lab_5b");
mysqli_select_db($conn, "Lab_5b");

$sql = "CREATE TABLE IF NOT EXISTS users (
    matric VARCHAR(10) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL
)";

if (mysqli_query($conn, $sql)) {
    echo "Siap! Database Lab_5b dan table users dah berjaya dicipta.";
} else {
    echo "Ralat: " . mysqli_error($conn);
}
?>