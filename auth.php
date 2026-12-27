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
        header("Location: ../view/login.html");
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if (($_SESSION["admin_role"] ?? null) !== "Admin") {
        die("Access denied.");
    }
}