<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
http_response_code(501);
echo json_encode(['status' => 'not_implemented', 'module' => 'quotations', 'target_phase' => 10]);
