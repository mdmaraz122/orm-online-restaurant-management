<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/product-model.php";
require_once __DIR__ . "/product-validation.php";
require_once __DIR__ . "/product-image.php";

$id = (int) productInput("id");
$product = getProductById($id);

if (!$product) {
    productResponse(false, "Product not found.");
}
if (productHasOrders($id)) {
    productResponse(false, "This product is used in an order. Set it to inactive instead.");
}
if (!deleteProduct($id)) {
    productResponse(false, "Could not delete the product.");
}
removeProductImage($product["image"]);
productResponse(true, "Product deleted successfully!");
