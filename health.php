<?php

require_once __DIR__ . '/includes/D1Client.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $d1 = new D1Client();
    if ($d1->ping()) {
        http_response_code(200);
        echo json_encode(['status' => 'ok', 'database' => 'connected']);
        exit;
    }
} catch (Throwable $e) {
    // Log error internally without exposing credentials or stack traces
    error_log('Health check D1 failure: ' . $e->getMessage());
}

http_response_code(500);
echo json_encode(['status' => 'error', 'database' => 'disconnected']);
