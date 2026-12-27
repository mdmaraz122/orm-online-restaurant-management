<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/category-model.php";
require_once __DIR__ . "/category-validation.php";

$id = (int) categoryInput("id");

if (!getCategoryById($id)) {
    categoryResponse(false, "Category not found.");
}
if (categoryHasProducts($id)) {
    categoryResponse(false, "This category has products. Set it to inactive instead.");
}
if (!deleteCategory($id)) {
    categoryResponse(false, "Could not delete the category.");
}
categoryResponse(true, "Category deleted successfully!");
