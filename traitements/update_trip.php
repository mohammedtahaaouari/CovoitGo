<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;

}
require_once '../config/db.php';

$id =(int) ($_POST['id'] ?? 0);
$driverId = $_SESSION['user_id'];
$departure = trim($_POST['departure_city'] ?? '');
$arrival = trim($_POST['arrival_city'] ?? '');
$date = $_POST['trip_date'] ?? '';
$time = $_POST['trip_time'] ?? '';
$price = (fload) ($_POST['price'] ?? 0);
$seats = (int) ($_POST['seats'] ?? 0);
$stmt = $conn->prepare('UPDATE trips SET departure_city = ?, arrival_city = ?,
trip_date = ?, trip_time = ?, price = ?, seats = ? WHERE id = ? AND driver_id = ?');
$stmt->bind_param('ssssdiii', $departure, $arrival, $date, $time, $price, $seats, $id, $driverId);
$stmt->execute();
header('Location: ../pages/my_trips.php?success=Trajet+modifié.');
exit;