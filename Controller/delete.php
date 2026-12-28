<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

header("Content-Type: application/json");

postOnly();
requireAdmin();

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid staff ID."
    ]);
    exit;
}

if ($id == ($_SESSION["admin_id"] ?? 0)) {
    echo json_encode([
        "success" => false,
        "message" => "You cannot delete your own account."
    ]);
    exit;
}

try {
    $result = deleteStaff($id);

    echo json_encode([
        "success" => $result,
        "message" => $result
            ? "Staff deleted successfully."
            : "Unable to delete staff."
    ]);
}
catch (mysqli_sql_exception $error) {
    echo json_encode([
        "success" => false,
        "message" => "Database error."
    ]);
}

exit;
