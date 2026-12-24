<?php
// Product-এর PHP validation ও JSON response। store, update ও delete তিনটাই এটা ব্যবহার করে।

function productResponse($success, $message, $errors = [])
{
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode(["success" => $success, "message" => $message, "errors" => $errors]);
    exit;
}

function productInput($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// $allowedCategories: getProductCategories() থেকে আসা তালিকা
function validateProduct($name, $categoryId, $price, $status, $allowedCategories)
{
    $errors = [];

    if ($name === "") {
        $errors["name"] = "Product name is required.";
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
        $errors["name"] = "Name must be 2 to 150 characters.";
    } elseif (!preg_match("/^[\p{L}\p{M}\p{N} &'().,-]+$/u", $name)) {
        $errors["name"] = "Name contains invalid characters.";
    }

    if (!in_array($categoryId, array_column($allowedCategories, "id"))) {
        $errors["category_id"] = "Select a valid category.";
    }

    if ($price === "") {
        $errors["price"] = "Price is required.";
    } elseif (!preg_match("/^\d{1,8}(\.\d{1,2})?$/", $price) || (float) $price <= 0) {
        $errors["price"] = "Enter a valid price, like 250 or 250.50.";
    }

    if (!in_array($status, ["active", "inactive"], true)) {
        $errors["status"] = "Select a valid status.";
    }

    return $errors;
}
