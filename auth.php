<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        die("Invalid request method.");
    }
}

function requireLogin() {
    if (
        ($_SESSION["accessControl"] ?? false) !== true &&
        !isset($_SESSION["admin_id"])
    ) {
        header("Location: ../view/login.php");
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if (!in_array($_SESSION["admin_role"] ?? null, ["Admin", "Manager"], true)) {
        die("Access denied.");
    }
}