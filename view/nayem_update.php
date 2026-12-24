<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
if (($_SESSION["Role"] ?? "") !== "admin") { http_response_code(403); exit("Administrator access required."); }
if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1", "::ffff:127.0.0.1"], true)) {
    http_response_code(403);
    die("Access denied.");
}
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/nayem_customer.php";
$id = $id ?? filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) { die("Invalid record ID."); }
$customer = getCustomer($id);
if (!$customer) { die("Customer not found."); }
$message = $message ?? "";
require __DIR__ . "/nayem_header.php";
?>
<h2>Edit Customer</h2>
<p class="error"><?php echo htmlspecialchars($message); ?></p>
<form action="../Controller/nayem_update.php?id=<?php echo htmlspecialchars($id); ?>" method="post">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
    <label>Customer Name
        <input type="text" name="CustomerName" maxlength="100"
            value="<?php echo htmlspecialchars($customerName ?? $customer["name"]); ?>">
    </label>
    <label>Customer ID
        <input type="text" name="CustomerID" maxlength="50"
            value="<?php echo htmlspecialchars($customerID ?? $customer["id_number"]); ?>">
    </label>
    <button type="submit">Update</button>
    <a href="nayem_dashboard.php">Cancel</a>
</form>
<?php require __DIR__ . "/nayem_footer.php"; ?>
