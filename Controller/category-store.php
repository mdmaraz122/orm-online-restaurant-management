<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/category-model.php";
require_once __DIR__ . "/category-validation.php";

// 1. Input নেওয়া
$name = categoryInput("name");
$status = categoryInput("status");

// 2. PHP validation
$errors = validateCategory($name, $status);
if (!empty($errors)) {
    categoryResponse(false, "Please fix the errors.", $errors);
}

// 3. Database-এ store
if (!createCategory($name, $status)) {
    categoryResponse(false, "Could not save the category.");
}
categoryResponse(true, "Category added successfully!");
