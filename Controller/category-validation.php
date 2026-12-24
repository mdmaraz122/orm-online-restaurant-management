<?php
// Category-র PHP validation ও JSON response। store, update ও delete তিনটাই এটা ব্যবহার করে।

// JavaScript-কে JSON উত্তর পাঠিয়ে কাজ শেষ করে
function categoryResponse($success, $message, $errors = [])
{
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode(["success" => $success, "message" => $message, "errors" => $errors]);
    exit;
}

// ভুল থাকলে ["field" => "message"] ফেরত দেয়, সব ঠিক থাকলে খালি array
function validateCategory($name, $status, $ignoreId = 0)
{
    $errors = [];

    if ($name === "") {
        $errors["name"] = "Category name is required.";
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors["name"] = "Name must be 2 to 100 characters.";
    } elseif (!preg_match("/^[\p{L}\p{M}\p{N} &'().,-]+$/u", $name)) {
        $errors["name"] = "Name contains invalid characters.";
    } elseif (categoryNameExists($name, $ignoreId)) {
        $errors["name"] = "This category already exists.";
    }

    if (!in_array($status, ["active", "inactive"], true)) {
        $errors["status"] = "Select a valid status.";
    }

    return $errors;
}

// POST থেকে text নেয়; array বা অন্য কিছু পাঠালে খালি ধরে
function categoryInput($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}
