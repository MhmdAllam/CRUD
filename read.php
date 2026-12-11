<?php
require_once "auth.php";
require_once "db.php";
header('Content-Type: application/json'); // Tells the client that the Response Body contains JSON data.


$sql = "SELECT * ,
(price + taxes + ads - discount) AS total FROM products WHERE user_id = :user_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'user_id' => $user_id
]);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($products);
