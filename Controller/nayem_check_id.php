<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/nayem_customer.php";
$field = $_GET["field"] ?? "";
if (is_string($field)) {
    $field = trim($field);
} else {
    $field = "";
}
$value = $_GET["value"] ?? "";
if (is_string($value)) {
    $value = trim($value);
} else {
    $value = "";
}
if ($value === "" || strlen($value) > 50 ||
    !in_array($field, ["id", "username"], true)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid request."]);
    exit;
}
if ($field === "id") {
    $exists = customerIdExists($value);
} else {
    $exists = usernameExists($value);
}
echo json_encode(["exists" => $exists]);
