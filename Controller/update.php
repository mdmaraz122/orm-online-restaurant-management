<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

requireLogin();
requireAdmin();
postOnly();

$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$role = $_POST["role"] ?? "";
$gender = strtolower($_POST["gender"] ?? "");


// Validate ID

if (!$id || $id < 1) {
    die("Invalid staff ID.");
}

if ($id == $_SESSION["admin_id"]) {
    die("You cannot edit your own account.");
}

$staff = getStaffById($id);

if (!$staff) {
    die("Staff not found.");
}


// Validate name

if (!preg_match("/^[a-zA-Z ]{3,100}$/", $name)) {
    die("Invalid name.");
}


// Validate email

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}


// Check duplicate email

if ($email != $staff["email"] && emailExists($email)) {
    die("Email already exists.");
}


// Validate phone

if (!preg_match("/^[0-9]{11}$/", $phone)) {
    die("Phone number must contain 11 digits.");
}


// Validate role

if (!in_array($role, ["Manager", "Cashier", "Head Chef"], true)) {
    die("Invalid role.");
}


// Validate gender

if (!in_array($gender, ["male", "female"], true)) {
    die("Invalid gender.");
}


// Update staff

try {

    $result = updateStaff(
        $id,
        $name,
        $email,
        $phone,
        $role,
        $gender
    );

    if ($result) {

        header("Location: ../View/dashboard.php");
        exit;

    } else {

        die("Unable to update staff.");
    }

} catch (mysqli_sql_exception $error) {

    die("Database update failed.");
}