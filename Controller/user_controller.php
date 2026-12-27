<?php
// Controller/user_controller.php — users table er Add / Update / Delete + server-side validation

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/User.php";

requireLogin();
postOnly();

// CSRF token check
$csrf = $_POST["csrf_token"] ?? "";
if (!is_string($csrf) || !isset($_SESSION["csrf_token"]) || !is_string($_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $csrf)) {
    $_SESSION["user_errors"] = ["general" => "Invalid form request. Reload the page and try again."];
    header("Location: ../view/user_management.php");
    exit;
}

$action = trim((string) ($_POST["action"] ?? ""));

// ---- DELETE USER ----
if ($action === "delete") {
    $id = (int) ($_POST["id"] ?? 0);

    if ($id <= 0) {
        $_SESSION["user_errors"] = ["general" => "Invalid user ID."];
        header("Location: ../view/user_management.php");
        exit;
    }

    if (isset($_SESSION["admin_id"]) && $id === (int) $_SESSION["admin_id"]) {
        $_SESSION["user_errors"] = ["general" => "You cannot delete the currently logged-in account."];
        header("Location: ../view/user_management.php");
        exit;
    }

    $res = deleteUser($id);
    if ($res["ok"] && $res["affected"] > 0) {
        $_SESSION["user_success"] = "User deleted successfully.";
    } else {
        $_SESSION["user_errors"] = ["general" => "Could not delete user. User may not exist."];
    }

    header("Location: ../view/user_management.php");
    exit;
}

// ---- ADD OR UPDATE USER ----
if ($action !== "add" && $action !== "update") {
    $_SESSION["user_errors"] = ["general" => "Invalid action."];
    header("Location: ../view/user_management.php");
    exit;
}

$id       = (int) ($_POST["id"] ?? 0);
$name     = trim((string) ($_POST["name"] ?? ""));
$email    = trim((string) ($_POST["email"] ?? ""));
$phone    = trim((string) ($_POST["phone"] ?? ""));
$role     = trim((string) ($_POST["role"] ?? ""));
$gender   = trim((string) ($_POST["gender"] ?? ""));
$status   = trim((string) ($_POST["status"] ?? ""));
$password = (string) ($_POST["password"] ?? "");

$errors = [];

if ($action === "update") {
    if ($id <= 0 || !findUserById($id)) {
        $_SESSION["user_errors"] = ["general" => "Selected user was not found."];
        header("Location: ../view/user_management.php");
        exit;
    }
}

// Name validation
if ($name === "") {
    $errors["name"] = "Full name is required.";
} elseif (strlen($name) < 2 || strlen($name) > 100) {
    $errors["name"] = "Full name must be between 2 and 100 characters.";
} elseif (!preg_match("/^[A-Za-z .'-]+$/", $name)) {
    $errors["name"] = "Full name can only contain letters, spaces, dots, apostrophes, and hyphens.";
}

// Email validation + duplicate check
if ($email === "") {
    $errors["email"] = "Email address is required.";
} elseif (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
} elseif (userEmailExists($email, $action === "update" ? $id : 0)) {
    $errors["email"] = "This email address is already registered.";
}

// Phone validation
if ($phone === "") {
    $errors["phone"] = "Phone number is required.";
} elseif (!preg_match("/^[0-9+\- ]{7,20}$/", $phone)) {
    $errors["phone"] = "Phone must be 7 to 20 characters (digits, +, -, or spaces).";
}

// Role allowlist (DB ENUM onujayi)
$allowedRoles = ["Manager", "Cashier", "Head Chef"];
if (!in_array($role, $allowedRoles, true)) {
    $errors["role"] = "Please select a valid role.";
}

// Gender allowlist (DB ENUM onujayi)
$allowedGenders = ["male", "female"];
if (!in_array($gender, $allowedGenders, true)) {
    $errors["gender"] = "Please select a valid gender.";
}

// Status allowlist (DB ENUM onujayi)
$allowedStatuses = ["active", "inactive"];
if (!in_array($status, $allowedStatuses, true)) {
    $errors["status"] = "Please select a valid status.";
}

// Password validation (Add e compulsory; Update e optional)
$passwordHash = "";
if ($action === "add") {
    if ($password === "") {
        $errors["password"] = "Password is required for a new user.";
    } elseif (strlen($password) < 6 || strlen($password) > 100) {
        $errors["password"] = "Password must be between 6 and 100 characters.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }
} else {
    if ($password !== "") {
        if (strlen($password) < 6 || strlen($password) > 100) {
            $errors["password"] = "New password must be between 6 and 100 characters.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        }
    }
}

// Validation error thakle sticky input shoho redirect (PRG pattern)
if (!empty($errors)) {
    $_SESSION["user_errors"] = $errors;
    $_SESSION["user_old"] = [
        "id"     => $action === "update" ? $id : 0,
        "name"   => $name,
        "email"  => $email,
        "phone"  => $phone,
        "role"   => $role,
        "gender" => $gender,
        "status" => $status
    ];
    $_SESSION["user_form_mode"] = $action;
    header("Location: ../view/user_management.php");
    exit;
}

// Save to DB
if ($action === "add") {
    $res = createUser($name, $email, $phone, $role, $gender, $passwordHash, $status);
    if ($res["ok"]) {
        $_SESSION["user_success"] = "User added successfully.";
    } elseif ($res["errno"] === 1062) {
        $_SESSION["user_errors"] = ["email" => "This email address is already registered."];
        $_SESSION["user_old"] = [
            "id" => 0, "name" => $name, "email" => $email,
            "phone" => $phone, "role" => $role, "gender" => $gender, "status" => $status
        ];
        $_SESSION["user_form_mode"] = "add";
    } else {
        $_SESSION["user_errors"] = ["general" => "Database error while adding user."];
    }
} else {
    $res = updateUser($id, $name, $email, $phone, $role, $gender, $status, $passwordHash);
    if ($res["ok"]) {
        $_SESSION["user_success"] = "User updated successfully.";
    } elseif ($res["errno"] === 1062) {
        $_SESSION["user_errors"] = ["email" => "This email address is already registered."];
        $_SESSION["user_old"] = [
            "id" => $id, "name" => $name, "email" => $email,
            "phone" => $phone, "role" => $role, "gender" => $gender, "status" => $status
        ];
        $_SESSION["user_form_mode"] = "update";
    } else {
        $_SESSION["user_errors"] = ["general" => "Database error while updating user."];
    }
}

header("Location: ../view/user_management.php");
exit;