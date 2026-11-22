<?php

declare(strict_types=1);

require_once(__DIR__.'/../../src/Controllers/ApiServiceController.php');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

try {
    $controller = new ApiServiceController();
    $stats = $controller->all_api_services();
    $services = [];

    foreach (($stats['data'] ?? []) as $service) {
        $statusColor = ApiServiceController::get_status_color($service);
        $service['status_color'] = $statusColor['color'] ?? '#0d6efd';
        $service['status_class'] = $statusColor['class'] ?? 'secondary';
        $services[] = $service;
    }

    echo json_encode([
        'success' => true,
        'stats' => [
            'online' => (int)($stats['online'] ?? 0),
            'slow' => (int)($stats['slow'] ?? 0),
            'unknown' => (int)($stats['unknown'] ?? 0),
            'failed' => (int)($stats['failed'] ?? 0),
        ],
        'services' => $services,
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $exception) {
    error_log('Dashboard AJAX error: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to retrieve dashboard statistics.']);
}