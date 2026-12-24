<?php

require_once __DIR__ . "/../auth.php";
header("Cache-Control: no-store");
if (isset($_SESSION["LoggedInId"])) {
    header("Location: ../view/nayem_contact_form.php");
    exit;
}
$loginError = $_SESSION["LoginError"] ?? "";
$loginMessage = $_SESSION["LoginMessage"] ?? "";
$rememberedUsername = $_COOKIE["RememberedUsername"] ?? "";
if (is_string($rememberedUsername)) {
    $rememberedUsername = trim($rememberedUsername);
} else {
    $rememberedUsername = "";
}
$customerUsername = $_SESSION["LoginUsername"] ?? $rememberedUsername;
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"], $_SESSION["LoginUsername"]);
require __DIR__ . "/nayem_header.php";
?>
<section class="contact-box">
    <h2>Contact Us</h2>
    <p class="error"><?php echo htmlspecialchars($loginError); ?></p>
    <p><?php echo htmlspecialchars($loginMessage); ?></p>
    <p class="error" id="loginJsErrors" aria-live="polite"></p>
    <form id="loginForm" action="../Controller/nayem_loginValidation.php" method="post"
        onsubmit="return validateLoginForm()">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
        <input type="hidden" name="login_mode" value="customer">
        <label>Username
            <input type="text" name="CustomerUsername" autocomplete="username" value="<?php echo htmlspecialchars($customerUsername); ?>">
        </label>
        <label>Password <input type="password" name="CustomerPassword" autocomplete="current-password"></label>
        <label>
            <input type="checkbox" name="RememberUsername" value="yes"> Remember my username
        </label>
        <div class="contact-actions">
            <button type="submit" class="contact-submit">Login</button>
            <a href="nayem_dashboard.php">User Manage</a>
            <a href="nayem_register.php">Register</a>
        </div>
    </form>
</section>
<?php require __DIR__ . "/nayem_footer.php"; ?>