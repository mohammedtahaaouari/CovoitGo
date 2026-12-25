<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    header('Location: ../pages/login.php?error=Tous+les+champs+sont+obligatoires.');
    exit;
}

$stmt = $conn->prepare('SELECT id, name, password FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    header('Location: ../pages/login.php?error=Email+ou+mot+de+passe+incorrect.');
    exit;
}

$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['name'];

header('Location: ../pages/index.php');
exit;