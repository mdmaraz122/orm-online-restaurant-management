<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
$contactResult = $_SESSION["ContactResult"] ?? [];
// Older submissions in an active session can still use the previous labels.
if (isset($contactResult["Name"])) {
    $contactResult["Customer Name"] = $contactResult["Name"];
    unset($contactResult["Name"]);
}
if (isset($contactResult["Student ID"])) {
    $contactResult["Customer ID"] = $contactResult["Student ID"];
    unset($contactResult["Student ID"]);
}
if (!$contactResult) {
    header("Location: ../view/nayem_contact_form.php");
    exit;
}
$showLogout = true;
require __DIR__ . "/nayem_header.php";
?>
<section class="contact-box">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["LoggedInName"] ?? $_SESSION["LoggedInUsername"]); ?></h2>
    <p id="sendMsg" role="status">Your contact information was submitted successfully.</p>
    <h3>Submitted Contact Information</h3>
    <?php foreach ($contactResult as $label => $value) { ?>
        <p><strong><?php echo htmlspecialchars($label); ?>:</strong> <?php if ($value === "") { echo "Not provided"; } else { echo htmlspecialchars($value); } ?></p>
    <?php } ?>
    <div class="contact-actions">
        <a href="../view/nayem_contact_form.php?restore=1">Back to Contact Form</a>
        <a href="nayem_dashboard.php">User Manage</a>
    </div>
</section>
<?php require __DIR__ . "/nayem_footer.php"; ?>