<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

postOnly();

$email = strtolower(trim($_POST["email"] ?? ""));
$password = $_POST["password"] ?? "";
$remember = isset($_POST["remember"]);

$errors = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email.";
}

if ($password === "") {
    $errors["password"] = "Enter your password.";
}

if (!empty($errors)) {

    $_SESSION["accessControl"] = false;

    unset($_SESSION["admin_id"]);
    unset($_SESSION["admin_name"]);
    unset($_SESSION["admin_email"]);
    unset($_SESSION["admin_role"]);

    $_SESSION["login_errors"] = $errors;
    $_SESSION["login_email"] = $email;

    header("Location: ../View/login.php");
    exit;
}

$admin = findAdminByEmail($email);

if ($admin && password_verify($password, $admin["password"])) {

    session_regenerate_id(true);

    $_SESSION["accessControl"] = true;

    $_SESSION["admin_id"] = $admin["id"];
    $_SESSION["admin_name"] = $admin["name"];
    $_SESSION["admin_email"] = $admin["email"];
    $_SESSION["admin_role"] = $admin["role"];

    if ($remember) {

        setcookie("remember_admin", $email, time() + 604800, "/");

    } else {

        setcookie("remember_admin", "", time() - 3600, "/");
    }

    header("Location: ../View/dashboard.php");
    exit;

} else {

    $_SESSION["accessControl"] = false;

    unset($_SESSION["admin_id"]);
    unset($_SESSION["admin_name"]);
    unset($_SESSION["admin_email"]);
    unset($_SESSION["admin_role"]);

    $_SESSION["login_errors"]["general"] = "Invalid email or password.";
    $_SESSION["login_email"] = $email;

    header("Location: ../View/login.php");
    exit;
}