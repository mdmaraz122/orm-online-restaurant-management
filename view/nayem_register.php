<?php
require_once __DIR__ . "/../auth.php";
header("Cache-Control: no-store");
if (isset($_SESSION["LoggedInId"])) {
    header("Location: ../view/nayem_contact_form.php");
    exit;
}
$errors = $errors ?? [];
$customerName = $customerName ?? "";
$customerID = $customerID ?? "";
$customerUsername = $customerUsername ?? "";
$customerEmail = $customerEmail ?? "";
$customerWebsite = $customerWebsite ?? "";
$customerComment = $customerComment ?? "";
$customerGender = $customerGender ?? "";
require __DIR__ . "/nayem_header.php";
?>
<h2>Customer Registration</h2>
<p class="error" id="jsErrors"></p>
<p class="error"><?php echo htmlspecialchars($errors["Form"] ?? ""); ?></p>
<form action="../Controller/nayem_validate.php" method="post"
    enctype="multipart/form-data" onsubmit="return validateForm()" novalidate>
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
    <label>Customer Name *
        <input type="text" id="CustomerName" name="CustomerName" maxlength="100"
            value="<?php echo htmlspecialchars($customerName); ?>">
    </label>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerName"] ?? ""); ?></span>
    <label>Customer ID *
        <input type="text" id="CustomerID" name="CustomerID" maxlength="50"
            value="<?php echo htmlspecialchars($customerID); ?>">
    </label>
    <span id="idMessage"></span>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerID"] ?? ""); ?></span>
    <label>Username *
        <input type="text" id="CustomerUsername" name="CustomerUsername" autocomplete="username"
            maxlength="50" value="<?php echo htmlspecialchars($customerUsername); ?>">
    </label>
    <span id="usernameMessage"></span>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerUsername"] ?? ""); ?></span>
    <label>Email *
        <input type="email" id="CustomerEmail" name="CustomerEmail" maxlength="254"
            value="<?php echo htmlspecialchars($customerEmail); ?>">
    </label>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerEmail"] ?? ""); ?></span>
    <label>Password *
        <input type="password" id="CustomerPassword" name="CustomerPassword" autocomplete="new-password"
            maxlength="72">
    </label>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerPassword"] ?? ""); ?></span>
    <label>Website (optional)
        <input type="text" id="CustomerWebsite" name="CustomerWebsite"
            maxlength="255" value="<?php echo htmlspecialchars($customerWebsite); ?>">
    </label>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerWebsite"] ?? ""); ?></span>
    <label>Comment (optional)
        <textarea name="CustomerComment" maxlength="500"><?php echo htmlspecialchars($customerComment); ?></textarea>
    </label>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerComment"] ?? ""); ?></span>
    <p>Gender *
        <?php foreach (["male", "female", "other"] as $gender) { ?>
            <label class="inline"><input type="radio" name="CustomerGender"
                value="<?php echo $gender; ?>"
                <?php if ($customerGender === $gender) echo "checked"; ?>>
                <?php echo ucfirst($gender); ?></label>
        <?php } ?>
    </p>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerGender"] ?? ""); ?></span>
    <label>Photo (optional, JPG/PNG, max 2 MB)
        <input type="file" name="CustomerPhoto" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?php echo htmlspecialchars($errors["CustomerPhoto"] ?? ""); ?></span>
    <button type="submit">Register</button>
</form>
<?php require __DIR__ . "/nayem_footer.php"; ?>
