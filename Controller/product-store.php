<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/product-model.php";
require_once __DIR__ . "/product-validation.php";
require_once __DIR__ . "/product-image.php";

// 1. Input নেওয়া
$name = productInput("name");
$categoryId = (int) productInput("category_id");
$price = productInput("price");
$status = productInput("status");

// 2. PHP validation (নতুন product-এ ছবি লাগবেই)
$errors = validateProduct($name, $categoryId, $price, $status, getProductCategories());
$imageError = productImageSelected() ? validateProductImage() : "Product image is required.";
if ($imageError !== "") {
    $errors["image"] = $imageError;
}
if (!empty($errors)) {
    productResponse(false, "Please fix the errors.", $errors);
}

// 3. Process: ছবি Uploads folder-এ রাখা
$image = saveProductImage();
if ($image === "") {
    productResponse(false, "Could not save the image.");
}

// 4. Database-এ store (ছবির শুধু নাম)
if (!createProduct($categoryId, $name, $image, $price, $status)) {
    removeProductImage($image);
    productResponse(false, "Could not save the product.");
}
productResponse(true, "Product added successfully!");
