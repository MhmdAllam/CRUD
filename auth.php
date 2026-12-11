<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');

    echo json_encode([
        "error" => "You are not logged in"
    ]);

    exit;
}

header("Cache-Control: no-store");

$user_id = $_SESSION['user_id'];
