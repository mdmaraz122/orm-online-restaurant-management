<?php
// Controller/contact_controller.php — contacts table er status update o delete + validation

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Contact.php";

requireLogin();
postOnly();

// CSRF token check
$csrf = $_POST["csrf_token"] ?? "";
if (
    !is_string($csrf) ||
    !isset($_SESSION["csrf_token"]) ||
    !is_string($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $csrf)
) {
    $_SESSION["contact_errors"] = ["general" => "Invalid form request. Reload the page and try again."];
    header("Location: ../view/contact_management.php");
    exit;
}

$action = trim((string) ($_POST["action"] ?? ""));

// ---- DELETE CONTACT MESSAGE ----
if ($action === "delete") {
    $id = (int) ($_POST["id"] ?? 0);

    if ($id <= 0) {
        $_SESSION["contact_errors"] = ["general" => "Invalid message ID."];
        header("Location: ../view/contact_management.php");
        exit;
    }

    $res = deleteContact($id);
    if ($res["ok"] && $res["affected"] > 0) {
        $_SESSION["contact_success"] = "Message deleted successfully.";
    } else {
        $_SESSION["contact_errors"] = ["general" => "Could not delete message. It may not exist."];
    }

    header("Location: ../view/contact_management.php");
    exit;
}

// ---- UPDATE MESSAGE STATUS (new / read) ----
if ($action === "update_status") {
    $id     = (int) ($_POST["id"] ?? 0);
    $status = trim((string) ($_POST["status"] ?? ""));

    $errors = [];

    if ($id <= 0 || !findContactById($id)) {
        $errors["id"] = "Selected message was not found.";
    }

    $allowedStatuses = ["new", "read"];
    if (!in_array($status, $allowedStatuses, true)) {
        $errors["status"] = "Please select a valid status (new or read).";
    }

    if (!empty($errors)) {
        $_SESSION["contact_errors"] = $errors;
        $_SESSION["contact_old"] = [
            "id"     => $id,
            "status" => $status
        ];
        header("Location: ../view/contact_management.php");
        exit;
    }

    $res = updateContactStatus($id, $status);
    if ($res["ok"]) {
        $_SESSION["contact_success"] = "Message status updated successfully.";
    } else {
        $_SESSION["contact_errors"] = ["general" => "Database error while updating message status."];
    }

    header("Location: ../view/contact_management.php");
    exit;
}

$_SESSION["contact_errors"] = ["general" => "Invalid action."];
header("Location: ../view/contact_management.php");
exit;