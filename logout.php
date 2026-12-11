<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

session_start();

$_SESSION = [];

$params = session_get_cookie_params();

setcookie(
    session_name(),
    '',
    time() - 3600,
    $params['path'],
    $params['domain'],
    $params['secure'],
    $params['httponly'],


);


session_destroy(); // Destroys the stored Session data on the server

header("Location: login.html", true, 303);
exit;
