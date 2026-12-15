<?php
// deleteId: iruzkin bat ezabatzen du bere id-aren bidez.
// Jasotzen duena: POST bidez 'param' = {"id": 3} (JSON paketea).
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
$raw   = $_POST['param'] ?? '';
$param = is_string($raw) ? json_decode($raw) : null;
$id    = is_object($param) ? filter_var($param->id ?? null, FILTER_VALIDATE_INT) : false;

if ($id === false || $id <= 0) {
    http_response_code(400);
    echo json_encode(['msg' => 'error', 'error' => 'ID baliogabea.']);
    exit;
}

require __DIR__ . '/../konexioa.php';   // $pdo

try {
    $stmt = $pdo->prepare('DELETE FROM iruzkinak WHERE id = :id');
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Benetan ezabatu den egiaztatu
    if ($stmt->rowCount() > 0) {
        echo json_encode(['msg' => 'success', 'info' => 'Iruzkina ongi ezabatu da.'], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode(['msg' => 'error', 'error' => 'Ez da ID hori duen iruzkinik aurkitu.']);
    }
} catch (PDOException $e) {
    error_log('deleteId errorea: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['msg' => 'error', 'error' => 'Datu-basearen errorea.']);
}
