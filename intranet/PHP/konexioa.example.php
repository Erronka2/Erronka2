<?php
// Datu-baserako konexioa (PDO). Fitxategi hau EZ da GitHub-era igotzen.
$host    = 'localhost';
$db      = 'intranet';
$user    = 'intranet_user';
$pass    = 'PASAHITZA_HEMEN';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log('Konexio errorea: ' . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['msg' => 'error']);
    exit;
}
