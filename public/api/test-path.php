<?php
header("Content-Type: application/json");

echo json_encode([
    "message" => "API path test successful!",
    "request_uri" => $_SERVER['REQUEST_URI'] ?? 'unknown',
    "script_name" => $_SERVER['SCRIPT_NAME'] ?? 'unknown',
    "path_info" => $_SERVER['PATH_INFO'] ?? 'unknown',
    "query_string" => $_SERVER['QUERY_STRING'] ?? 'unknown'
], JSON_PRETTY_PRINT);