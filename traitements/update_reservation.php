<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}
require_once '../config/db.php';

$reservationId = (int)($_POST['reservation_id'] ?? 0);
$status        = $_POST['status'] ?? '';
$driverId      = $_SESSION['user_id'];

$allowed = ['en attente', 'confirmée', 'annulée'];
if ($reservationId <= 0 || !in_array($status, $allowed)) {
    header('Location: ../pages/reservations.php?error=Statut+invalide.');
    exit;
}

$sql = "UPDATE reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        SET reservations.status = ?
        WHERE reservations.id = ? AND trips.driver_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('sii', $status, $reservationId, $driverId);
$stmt->execute();

header('Location: ../pages/reservations.php?success=Statut+mis+à+jour.');
exit;