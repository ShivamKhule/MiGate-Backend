<?php
header("Content-Type: application/json");

echo json_encode([
    "message" => "Test route is working!",
    "uri" => $_SERVER['REQUEST_URI'] ?? 'unknown',
    "script_name" => $_SERVER['SCRIPT_NAME'] ?? 'unknown',
    "path_info" => $_SERVER['PATH_INFO'] ?? 'unknown'
], JSON_PRETTY_PRINT);