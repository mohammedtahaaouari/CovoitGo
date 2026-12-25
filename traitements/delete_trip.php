<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}
require_once '../config/db.php';

$id       = (int)($_POST['id'] ?? 0);
$driverId = $_SESSION['user_id'];

$stmt = $conn->prepare('DELETE FROM trips WHERE id = ? AND driver_id = ?');
$stmt->bind_param('ii', $id, $driverId);
$stmt->execute();

header('Location: ../pages/my_trips.php?success=Trajet+supprimé.');
exit;