<?php

session_start();
require_once "db.php";

header('Content-Type: text/plain');

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($username) || !is_string($password)) {
    http_response_code(400);
    exit("Invalid input");
}

$username = trim($username);

if ($username === '' || $password === '') {
    http_response_code(400);
    exit("Username and password are required");
}


$stmt = $pdo->prepare(
    "SELECT id, username, password_hash
     FROM users
     WHERE username = :username"
);

$stmt->execute([
    'username' => $username
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    exit("Invalid username or password");
}

session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

http_response_code(200);


// Redirect the user after successful Login

header("Location: crud.php", true, 303);
exit;
