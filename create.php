<?php
require_once "auth.php";
require_once "db.php";
header('Content-Type: text/plain');
// Receive the data
$title = $_POST['title'] ?? '';
$price = $_POST['price'] ?? '';
$taxes = $_POST['taxes'] ?? 0;
$ads = $_POST['ads'] ?? 0;
$discount = $_POST['discount'] ?? 0;
$category = $_POST['category'] ?? '';
$count = filter_var($_POST['count'] ?? '', FILTER_VALIDATE_INT);


// Validate the received data

if (
    !is_string($title) || trim($title) === '' ||
    !is_string($category) || trim($category) === '' ||
    !is_numeric($price) || $price < 0 ||
    !is_numeric($ads) || $ads < 0 ||
    !is_numeric($discount) || $discount < 0 ||
    !is_numeric($taxes) || $taxes < 0 ||
    $count === false || $count < 1 || $count > 1000
) {
    http_response_code(400);
    exit("Invalid product data");
}


// Insert the product into MySQL

$stmt = $pdo->prepare(
    "INSERT INTO products (title, price, taxes, ads, discount, category ,user_id)
                  VALUES (:title, :price, :taxes, :ads, :discount, :category,:user_id)"


);


for ($i = 0; $i < $count; $i++) {
    $stmt->execute([
        'title' => $title,
        'price' => $price,
        'taxes' => $taxes,
        'ads' => $ads,
        'discount' => $discount,
        'category' => $category,
        'user_id' => $user_id
    ]);
}
http_response_code(201);
echo "Product created successfully";
