<?php
// insert: iruzkin berri bat gehitzen du.
// Jasotzen duena: POST bidez 'param' = {"testua": "..."} (JSON paketea).
header('Content-Type: application/json; charset=utf-8');

session_start();
if (!isset($_SESSION['erabiltzailea'])) {
    http_response_code(401);
    echo json_encode(['msg' => 'error', 'error' => 'Saioa hasi behar da.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['msg' => 'error', 'error' => 'POST bidez bidali behar da.']);
    exit;
}

// JSON paketea irakurri (stripslashes gabe: JSON-ak barra atzerakoak behar ditu)
$raw    = $_POST['param'] ?? '';
$param  = is_string($raw) ? json_decode($raw) : null;
$testua = (is_object($param) && isset($param->testua) && is_string($param->testua))
    ? trim($param->testua)
    : '';

if ($testua === '' || strlen($testua) > 2000) {
    http_response_code(400);
    echo json_encode(['msg' => 'error', 'error' => 'Iruzkina ezin da hutsik egon, ezta luzeegia izan ere.']);
    exit;
}

// Egilea saiotik hartzen da, ez bezeroak bidalitakotik
$egilea = $_SESSION['izena'] ?? $_SESSION['erabiltzailea'];

require __DIR__ . '/../konexioa.php';   // $pdo

try {
    $stmt = $pdo->prepare('INSERT INTO iruzkinak (egilea, testua) VALUES (:egilea, :testua)');
    $stmt->bindParam(':egilea', $egilea);
    $stmt->bindParam(':testua', $testua);
    $stmt->execute();

    echo json_encode(['msg' => 'success', 'info' => 'Iruzkina ongi gehitu da.'], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('insert errorea: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['msg' => 'error', 'error' => 'Datu-basearen errorea.']);
}
