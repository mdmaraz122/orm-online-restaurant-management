<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
if (($_SESSION["Role"] ?? "") !== "admin") { http_response_code(403); exit("Administrator access required."); }
header("Cache-Control: no-store");
csrfPostOnly();
require_once __DIR__ . "/../Model/nayem_customer.php";
$id = filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
if (!getCustomer($id)) { die("Customer not found."); }
$customerName = $_POST["CustomerName"] ?? "";
if (is_string($customerName)) {
    $customerName = trim($customerName);
} else {
    $customerName = "";
}
$customerID = $_POST["CustomerID"] ?? "";
if (is_string($customerID)) {
    $customerID = trim($customerID);
} else {
    $customerID = "";
}
if (strlen($customerName) > 100 ||
    !preg_match("/^[\\p{L} '-]+$/u", $customerName) ||
    !preg_match("/^[A-Za-z0-9-]{1,50}$/", $customerID)) {
    $message = "Enter a valid name and customer ID.";
} elseif (updateCustomer($id, $customerName, $customerID)) {
    $_SESSION["DashboardMessage"] = "Customer updated.";
    header("Location: ../view/nayem_dashboard.php");
    exit;
} else {
    $message = "Update failed. Check the customer ID.";
}
require __DIR__ . "/../view/nayem_update.php";
