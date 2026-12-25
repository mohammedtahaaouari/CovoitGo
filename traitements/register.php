<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/register.php');
    exit;
}

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($name) || empty($email) || empty($phone) || empty($password)) {
    header('Location: ../pages/register.php?error=Tous+les+champs+sont+obligatoires.');
    exit;
}

$check = $conn->prepare('SELECT id FROM users WHERE email = ?');
$check->bind_param('s', $email);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    header('Location: ../pages/register.php?error=Cet+email+est+déjà+utilisé.');
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $name, $email, $phone, $hash);
$stmt->execute();

header('Location: ../pages/login.php?success=Compte+créé.+Vous+pouvez+vous+connecter.');
exit;