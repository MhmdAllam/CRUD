<?php
require_once "auth.php";
require_once "db.php";
header('Content-Type: text/plain');

// Receive the data
$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
// We receive id because we need to know which product to update.

$title = $_POST['title'] ?? '';
$price = $_POST['price'] ?? '';
$taxes = $_POST['taxes'] ?? 0;
$ads = $_POST['ads'] ?? 0;
$discount = $_POST['discount'] ?? 0;
$category = $_POST['category'] ?? '';
// $count = filter_var($_POST['count'] ?? '', FILTER_VALIDATE_INT);
// We don't receive count because we're updating one existing product.


// Validate the received data

if (
    $id === false || $id < 1 ||
    !is_string($title) || trim($title) === '' ||
    !is_string($category) || trim($category) === '' ||
    !is_numeric($price) || $price < 0 ||
    !is_numeric($ads) || $ads < 0 ||
    !is_numeric($discount) || $discount < 0 ||
    !is_numeric($taxes) || $taxes < 0
) {
    http_response_code(400);
    exit("Invalid product data");
}


//  UPDATE query


$stmt = $pdo->prepare(
    "UPDATE products SET
        title = :title,
        price = :price,
        taxes = :taxes,
        ads = :ads,
        discount = :discount,
        category = :category
     WHERE id = :id AND user_id = :user_id"

);


$stmt->execute([
    'title' => $title,
    'price' => $price,
    'taxes' => $taxes,
    'ads' => $ads,
    'discount' => $discount,
    'category' => $category,
    'id' => $id,
    'user_id' => $user_id
]);

http_response_code(200);
echo "Product updated successfully";
