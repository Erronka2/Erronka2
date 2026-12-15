<?php
// getAll: iruzkin guztiak itzultzen ditu JSON formatuan.
header('Content-Type: application/json; charset=utf-8');

session_start();
if (!isset($_SESSION['erabiltzailea'])) {
    http_response_code(401);
    echo json_encode(['msg' => 'error', 'error' => 'Saioa hasi behar da.']);
    exit;
}

require __DIR__ . '/../konexioa.php';   // $pdo

try {
    $stmt = $pdo->prepare('SELECT id, egilea, testua, data FROM iruzkinak ORDER BY data DESC, id DESC');
    $stmt->execute();
    $iruzkinak = $stmt->fetchAll();

    echo json_encode(
        ['msg' => 'success', 'data' => $iruzkinak],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );
} catch (PDOException $e) {
    error_log('getAll errorea: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['msg' => 'error', 'error' => 'Datu-basearen errorea.']);
}

