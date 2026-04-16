<?php
$conn = new mysqli(
    "sql107.infinityfree.com",
    "if0_40973243",
    "apppetcare123",
    "if0_40973243_petcare"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
