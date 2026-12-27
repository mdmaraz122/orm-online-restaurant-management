<?php
require_once __DIR__ . "/../auth.php";
csrfPostOnly();
require_once __DIR__ . "/../Model/nayem_authentication.php";

$mode = (($_POST["login_mode"] ?? "") === "admin") ? "admin" : "customer";
$customerUsername = $_POST["CustomerUsername"] ?? "";
$customerUsername = is_string($customerUsername) ? trim($customerUsername) : "";
$customerPassword = $_POST["CustomerPassword"] ?? "";
$account = is_string($customerPassword) ? authenticateCustomer($customerUsername, $customerPassword) : null;

if (!$account || ($mode === "admin" && ($account["role"] ?? "") !== "admin")) {
    if ($mode === "admin") {
        $_SESSION["AdminLoginError"] = "Invalid administrator username/password, or this account is not an administrator.";
        header("Location: ../view/nayem_admin_login.php");
    } else {
        $_SESSION["LoginError"] = "Wrong username or password.";
        $_SESSION["LoginUsername"] = $customerUsername;
        header("Location: ../view/nayem_contact.php");
    }
    exit;
}

session_regenerate_id(true);
$_SESSION["accessControl"] = true;
$_SESSION["LoggedInId"] = (int)$account["id"];
$_SESSION["LoggedInUsername"] = $account["username"];
$_SESSION["LoggedInName"] = $account["name"];
$_SESSION["Role"] = $account["role"];

if (isset($_POST["RememberUsername"])) {
    setcookie("RememberedUsername", $account["username"], [
        "expires" => time() + 86400 * 7,
        "path" => $cookiePath,
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
    ]);
} else {
    setcookie("RememberedUsername", "", [
        "expires" => time() - 3600,
        "path" => $cookiePath,
        "httponly" => true,
        "samesite" => "Lax",
        "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
    ]);
}

if (($account["role"] ?? "") === "admin") {
    header("Location: ../view/nayem_dashboard.php");
} else {
    header("Location: ../view/nayem_contact_form.php");
}
exit;
