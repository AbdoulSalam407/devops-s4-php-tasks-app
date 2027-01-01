<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/Database.php';

$checks = [];
$status = 'ok';

// Check PHP
$checks['php'] = [
    'status'  => 'ok',
    'version' => phpversion(),
];

// Check Database
try {
    $db  = Database::getInstance();
    $pdo = $db->getPdo();
    $pdo->query('SELECT 1');
    $checks['database'] = ['status' => 'ok'];
} catch (Exception $e) {
    $checks['database'] = ['status' => 'error', 'message' => $e->getMessage()];
    $status = 'error';
}

$code = $status === 'ok' ? 200 : 503;
http_response_code($code);

echo json_encode([
    'status'  => $status,
    'time'    => date(DATE_ATOM),
    'version' => getenv('APP_VERSION') ?: '1.0.0',
    'checks'  => $checks,
], JSON_PRETTY_PRINT);
