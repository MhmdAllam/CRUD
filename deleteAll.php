<?php
require_once "auth.php";
require_once "db.php";
header('Content-Type: text/plain');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed");
}
$sql = "DELETE FROM products
        WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'user_id' => $user_id
]);


http_response_code(200);
echo "All Products deleted successfully";
