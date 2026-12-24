<?php
require_once __DIR__ . "/../auth.php";
header("Cache-Control: no-store");
if (!empty($_SESSION["LoggedInId"]) && ($_SESSION["Role"] ?? "") === "admin") {
    header("Location: nayem_dashboard.php"); exit;
}
$error = $_SESSION["AdminLoginError"] ?? "";
unset($_SESSION["AdminLoginError"]);
require __DIR__ . "/nayem_header.php";
?>
<section class="contact-box">
    <h2>Administrator Login – User Management</h2>
    <?php if ($error !== "") { ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php } ?>
    <form action="../Controller/nayem_loginValidation.php" method="post">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
        <input type="hidden" name="login_mode" value="admin">
        <label>Admin Username <input type="text" name="CustomerUsername" autocomplete="username" required></label>
        <label>Password <input type="password" name="CustomerPassword" autocomplete="current-password" required></label>
        <button type="submit" class="contact-submit">Login to User Management</button>
        <a href="nayem_contact.php">Back to customer login</a>
    </form>
</section>
<?php require __DIR__ . "/nayem_footer.php"; ?>
