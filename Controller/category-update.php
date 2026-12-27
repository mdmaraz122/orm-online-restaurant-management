<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/category-model.php";
require_once __DIR__ . "/category-validation.php";

// 1. Input নেওয়া
$id = (int) categoryInput("id");
$name = categoryInput("name");
$status = categoryInput("status");

if (!getCategoryById($id)) {
    categoryResponse(false, "Category not found.");
}

// 2. PHP validation
$errors = validateCategory($name, $status, $id);
if (!empty($errors)) {
    categoryResponse(false, "Please fix the errors.", $errors);
}

// 3. Database-এ update
if (!updateCategory($id, $name, $status)) {
    categoryResponse(false, "Could not update the category.");
}
categoryResponse(true, "Category updated successfully!");
