<?php

session_start();

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function postOnly()
{
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        die("Invalid request method.");
    }
}

function requireLogin()
{
    if (!isset($_SESSION["admin_id"])) {
        header("Location: ../View/login.php");
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if ($_SESSION["admin_role"] != "Admin") {
        die("Access denied.");
    }
}