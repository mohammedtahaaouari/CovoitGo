<?php
$host = '127.0.0.1';
$user = 'root';
$pass = 'root_secret_123';
$db   = 'covoitgo';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user,$pass, $db);$conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}