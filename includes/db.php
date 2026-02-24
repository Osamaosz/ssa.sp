<?php
// includes/db.php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "spark_academy";

try {
    $pdo = new PDO("mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed. Please run <a href='/sport/setup.php'>setup.php</a> first to install the database.");
}
?>