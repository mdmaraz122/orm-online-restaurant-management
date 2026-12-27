<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
if (($_SESSION["Role"] ?? "") !== "admin") { http_response_code(403); exit("Administrator access required."); }
header("Cache-Control: no-store");
csrfPostOnly();
require_once __DIR__ . "/../Model/nayem_customer.php";
$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getCustomer($id)) { die("Customer not found."); }
if (deleteCustomer($id)) {
    $_SESSION["DashboardMessage"] = "Customer deleted.";
} else {
    $_SESSION["DashboardMessage"] = "Delete failed.";
}
header("Location: ../view/nayem_dashboard.php");
exit;
