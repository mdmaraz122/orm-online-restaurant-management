<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

postOnly();
requireAdmin();

$name = trim($_POST["name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$phone = trim($_POST["phone"] ?? "");
$role = $_POST["role"] ?? "";
$gender = $_POST["gender"] ?? "";
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm"] ?? "";
$terms = isset($_POST["terms"]);

$errors = [];

if (strlen($name) < 3 || strlen($name) > 100 ||
    !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors["name"] = "Enter a valid full name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150) {
    $errors["email"] = "Enter a valid email.";
}
else if (emailExists($email)) {
    $errors["email"] = "This email is already registered.";
}

if (!preg_match("/^[0-9]{11}$/", $phone)) {
    $errors["phone"] = "Phone must contain exactly 11 digits.";
}

if (!in_array($role, ["Manager", "Cashier", "Head Chef"], true)) {
    $errors["role"] = "Select a valid role.";
}

if (!in_array($gender, ["Male", "Female"], true)) {
    $errors["gender"] = "Select a valid gender.";
}

if (strlen($password) < 8 || strlen($password) > 72) {
    $errors["password"] = "Password must contain 8 to 72 characters.";
}
else if (!preg_match("/[0-9]/", $password)) {
    $errors["password"] = "Password must contain a number.";
}

if ($password != $confirm) {
    $errors["confirm"] = "Passwords do not match.";
}

if (!$terms) {
    $errors["terms"] = "You must accept the terms.";
}

if (!empty($errors)) {

    $_SESSION["errors"] = $errors;

    $_SESSION["old"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "role" => $role,
        "gender" => $gender
    ];

    header("Location: ../view/admin-register.php");
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {

    $result = registerAdmin(
        $name,
        $email,
        $phone,
        $role,
        $gender,
        $passwordHash
    );

    if ($result) {
        $_SESSION["success"] = "Account created successfully.";
    }
    else {
        $_SESSION["errors"]["general"] = "Registration failed.";
    }

}
catch (mysqli_sql_exception $error) {

    $_SESSION["errors"]["general"] = "Unable to create account.";

}

header("Location: ../view/admin-register.php");
exit;