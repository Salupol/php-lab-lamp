<?php
$host = "localhost";
$user = "labuser";
$pass = "StrongPass123";
$db   = "lab_php";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Помилка підключення до БД: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
