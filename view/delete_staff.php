<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

requireLogin();
requireAdmin();

header("Content-Type: application/json");

postOnly();

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid staff ID."
    ]);

    exit;
}


if ($id == $_SESSION["admin_id"]) {

    echo json_encode([
        "success" => false,
        "message" => "You cannot delete your own account."
    ]);

    exit;
}


$staff = getStaffById($id);

if (!$staff) {

    echo json_encode([
        "success" => false,
        "message" => "Staff not found."
    ]);

    exit;
}


try {

    if (deleteStaff($id)) {

        echo json_encode([
            "success" => true,
            "message" => "Staff deleted successfully."
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Unable to delete staff."
        ]);
    }

} catch (mysqli_sql_exception $error) {

    echo json_encode([
        "success" => false,
        "message" => "Unable to delete staff. Check related records."
    ]);
}