<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/config/database.php';

try {
    $count = solar_count_enquiries();
    echo json_encode([
        'ok' => true,
        'database' => solar_db_driver(),
        'enquiryCount' => $count,
        'phpVersion' => PHP_VERSION,
        'timestamp' => gmdate('Y-m-d\TH:i:s\Z'),
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Database health check failed',
    ]);
}
