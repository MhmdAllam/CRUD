<?php
require_once "db.php";

header('Content-Type: text/plain');

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';


// validate data 

if (
    !is_string($username) ||
    !is_string($password) ||
    !is_string($confirm_password)
) {
    http_response_code(400);
    exit("Invalid input");
}

$username = trim($username);

if ($username === '' || strlen($username) > 50) {
    http_response_code(400);
    exit("Invalid username");
}

if (strlen($password) < 8 || strlen($password) > 72) {
    http_response_code(400);
    exit("Password must be between 8 and 72 bytes");
}

if ($password !== $confirm_password) {
    http_response_code(400);
    exit("Passwords do not match");
}

$stmt = $pdo->prepare(
    "SELECT id FROM users WHERE username = :username"
);

$stmt->execute([
    'username' => $username
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    http_response_code(409);
    exit("Username already exists");
}

// hasing 

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
INSERT INTO users ( username,password_hash ) VALUES ( :username, :password_hash )
");


$stmt->execute([
    'username' => $username,
    'password_hash' => $password_hash
]);

header("Location: login.html", true, 303);
exit;
