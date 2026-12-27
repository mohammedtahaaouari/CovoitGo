<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php?error=Connectez-vous+pour+réserver.');
    exit;
}
require_once '../config/db.php';

$tripId      = (int)($_POST['trip_id'] ?? 0);
$passengerId = $_SESSION['user_id'];
$seatsBooked = (int)($_POST['seats_booked'] ?? 0);

if ($tripId <= 0 || $seatsBooked <= 0) {
    header('Location: ../pages/index.php?error=Nombre+de+places+invalide.');
    exit;
}

$stmtTrip = $conn->prepare('SELECT driver_id, seats FROM trips WHERE id = ?');
$stmtTrip->bind_param('i', $tripId);
$stmtTrip->execute();
$trip = $stmtTrip->get_result()->fetch_assoc();

if (!$trip) {
    header('Location: ../pages/index.php?error=Trajet+introuvable.');
    exit;
}

if ((int)$trip['driver_id'] === (int)$passengerId) {
    header('Location: ../pages/index.php?error=Vous+ne+pouvez+pas+réserver+votre+propre+trajet.');
    exit;
}

$stmtSum = $conn->prepare("SELECT COALESCE(SUM(seats_booked), 0) AS total_booked FROM reservations WHERE trip_id = ? AND status != 'annulée'");
$stmtSum->bind_param('i', $tripId);
$stmtSum->execute();
$totalBooked = (int)$stmtSum->get_result()->fetch_assoc()['total_booked'];

$remainingSeats = (int)$trip['seats'] - $totalBooked;

if ($seatsBooked > $remainingSeats) {
    header('Location: ../pages/index.php?error=Pas+assez+de+places+disponibles.');
    exit;
}

$stmtInsert = $conn->prepare("INSERT INTO reservations (trip_id, passenger_id, seats_booked, status) VALUES (?, ?, ?, 'en attente')");
$stmtInsert->bind_param('iii', $tripId, $passengerId, $seatsBooked);
$stmtInsert->execute();

header('Location: ../pages/index.php?success=Réservation+enregistrée.');
exit;