<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/product-model.php";
require_once __DIR__ . "/product-validation.php";
require_once __DIR__ . "/product-image.php";

// 1. Input নেওয়া
$id = (int) productInput("id");
$name = productInput("name");
$categoryId = (int) productInput("category_id");
$price = productInput("price");
$status = productInput("status");

$product = getProductById($id);
if (!$product) {
    productResponse(false, "Product not found.");
}

// 2. PHP validation (update-এ নতুন ছবি না দিলেও চলবে)
$errors = validateProduct($name, $categoryId, $price, $status, getProductCategories($product["category_id"]));
$newImage = productImageSelected();
if ($newImage) {
    $imageError = validateProductImage();
    if ($imageError !== "") {
        $errors["image"] = $imageError;
    }
}
if (!empty($errors)) {
    productResponse(false, "Please fix the errors.", $errors);
}

// 3. Process: নতুন ছবি থাকলে save, না থাকলে আগেরটাই থাকবে
$image = $newImage ? saveProductImage() : $product["image"];
if ($newImage && $image === "") {
    productResponse(false, "Could not save the image.");
}

// 4. Database-এ update
if (!updateProduct($id, $categoryId, $name, $image, $price, $status)) {
    if ($newImage) {
        removeProductImage($image);
    }
    productResponse(false, "Could not update the product.");
}
if ($newImage) {
    removeProductImage($product["image"]);
}
productResponse(true, "Product updated successfully!");
