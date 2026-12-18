<?php
require_once __DIR__ . '/../../includes/auth.php';
header('Content-Type: application/json; charset=utf-8');
function json_out(array $data, int $status = 200): never { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit; }
if (!is_logged_in()) { json_out(['ok'=>false,'erro'=>'Não autenticado'], 401); }
