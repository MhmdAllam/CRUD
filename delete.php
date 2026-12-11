<?php
require_once "auth.php";
require_once "db.php";
header('Content-Type: text/plain');
// Receive the data
$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
// We receive id because we need to know which product to delete.

if ($id === false || $id < 1) {
    http_response_code(400);
    exit("Invalid product ID");
}

$stmt = $pdo->prepare(
    "DELETE FROM products WHERE id = :id AND user_id = :user_id"
);

$stmt->execute(['id' => $id,  'user_id' => $user_id]);

http_response_code(200);
echo "Product deleted successfully";
