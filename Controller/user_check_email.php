<?php
// Controller/user_check_email.php — AJAX email availability check (JSON response)

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../auth.php";

if (!isset($_SESSION["accessControl"]) || $_SESSION["accessControl"] !== true) {
    http_response_code(401);
    echo json_encode([
        "ok"      => false,
        "exists"  => false,
        "message" => "Unauthorized. Please log in first."
    ]);
    exit;
}

require_once __DIR__ . "/../Model/User.php";

$email     = trim((string) ($_GET["email"] ?? ""));
$excludeId = (int) ($_GET["exclude_id"] ?? 0);

if ($email === "" || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "ok"      => false,
        "exists"  => false,
        "message" => "Enter a valid email address."
    ]);
    exit;
}

$exists = userEmailExists($email, $excludeId);

echo json_encode([
    "ok"      => true,
    "exists"  => $exists,
    "message" => $exists ? "Email is already registered." : "Email is available."
]);