<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

requireAdmin();
postOnly();

header("Content-Type: application/json");

$email = strtolower(trim($_POST["email"] ?? ""));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        "available" => false,
        "message" => "Enter a valid email."
    ]);

} else if (emailExists($email)) {

    echo json_encode([
        "available" => false,
        "message" => "Email is already registered."
    ]);

} else {

    echo json_encode([
        "available" => true,
        "message" => "Email is available."
    ]);
}