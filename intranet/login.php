<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$erabiltzailea = trim($_POST['erabiltzailea'] ?? '');
$pasahitza = $_POST['pasahitza'] ?? '';

require __DIR__ . "/konexioa.php";

$stmt = $db->prepare('SELECT pasahitza, izena FROM erabiltzaileak WHERE erabiltzailea = ?');
$stmt->bind_param('s', $erabiltzailea);
$stmt->execute();
$stmt->bind_result($hash, $izena);

if ($stmt->fetch() && password_verify($pasahitza, $hash)) {
    session_regenerate_id(true);
    $_SESSION['erabiltzailea'] = $erabiltzailea;
    $_SESSION['izena'] = $izena;
    header('Location: hasiera.php');
    exit;
}

header('Location: login.html?errorea=1');
exit;
