<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
$previous = [];
if (($_SERVER["REQUEST_METHOD"] ?? "") === "GET" && ($_GET["restore"] ?? "") === "1") {
    $previous = $_SESSION["ContactResult"] ?? [];
}
$previousPhone = substr($previous["Phone"] ?? "", 4);

$errors = $errors ?? [];
$customerName = $customerName ?? ($previous["Customer Name"] ?? $previous["Name"] ?? "");
$customerId = $customerId ?? ($previous["Customer ID"] ?? $previous["Student ID"] ?? "");
$email = $email ?? ($previous["Email"] ?? "");
$phone = $phone ?? $previousPhone;
$gender = $gender ?? ($previous["Gender"] ?? "");
$message = $message ?? "";
$terms = $terms ?? (($previous["Terms"] ?? "") === "Accepted" ? "yes" : "");
$website = $website ?? ($previous["Website"] ?? "");
$showLogout = true;
require __DIR__ . "/nayem_header.php";
?>
<section class="contact-box">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["LoggedInName"] ?? $_SESSION["LoggedInUsername"]); ?></h2>
    <p>Give your information to contact us.</p>
    <p class="error" id="contactJsErrors" aria-live="polite"></p>
    <p class="error"><?php echo htmlspecialchars($errors["Form"] ?? ""); ?></p>

    <form action="../Controller/nayem_contactValidation.php" method="post"
        enctype="multipart/form-data" onsubmit="return validateContactForm()" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">

        <label for="customerName">Customer Name</label>
        <input type="text" id="customerName" name="customerName" value="<?php echo htmlspecialchars($customerName); ?>">
        <p class="error" id="customerNameMsg"><?php echo htmlspecialchars($errors["customerName"] ?? ""); ?></p>

        <label for="customerId">Customer ID (8 digits)</label>
        <input type="text" id="customerId" name="customerId" inputmode="numeric" value="<?php echo htmlspecialchars($customerId); ?>">
        <p class="error" id="customerIdMsg"><?php echo htmlspecialchars($errors["customerId"] ?? ""); ?></p>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <p class="error" id="emailMsg"><?php echo htmlspecialchars($errors["email"] ?? ""); ?></p>

        <label for="phone">Bangladeshi Mobile Number</label>
        <div class="phone-field">
            <span>+880</span>
            <input type="tel" id="phone" name="phone" inputmode="numeric"
                placeholder="1712345678" value="<?php echo htmlspecialchars($phone); ?>">
        </div>
        <p class="error" id="phoneMsg"><?php echo htmlspecialchars($errors["phone"] ?? ""); ?></p>

        <fieldset>
            <legend>Gender</legend>
            <?php foreach (["Male", "Female", "Other"] as $option) { ?>
                <label class="inline">
                    <input type="radio" name="gender" value="<?php echo htmlspecialchars($option); ?>"
                        <?php if ($gender === $option) echo "checked"; ?>>
                    <?php echo htmlspecialchars($option); ?>
                </label>
            <?php } ?>
            <p class="error" id="genderMsg"><?php echo htmlspecialchars($errors["gender"] ?? ""); ?></p>
        </fieldset>

        <label for="website">Website (optional)</label>
        <input type="url" id="website" name="website" value="<?php echo htmlspecialchars($website); ?>">
        <p class="error"><?php echo htmlspecialchars($errors["website"] ?? ""); ?></p>

        <label for="message">Message</label>
        <textarea id="message" name="message"><?php echo htmlspecialchars($message); ?></textarea>
        <p id="count">Characters: 0</p>
        <p class="error" id="messageMsg"><?php echo htmlspecialchars($errors["message"] ?? ""); ?></p>

        <label for="CustomerPhoto">Photo (optional, JPG/PNG, max 2 MB)</label>
        <input type="file" id="CustomerPhoto" name="CustomerPhoto" accept="image/jpeg,image/png">
        <p class="error"><?php echo htmlspecialchars($errors["CustomerPhoto"] ?? ""); ?></p>

        <label><input type="checkbox" id="terms" name="terms" value="yes"
            <?php if ($terms === "yes") echo "checked"; ?>> I agree to the terms</label>
        <p class="error" id="termsMsg"><?php echo htmlspecialchars($errors["terms"] ?? ""); ?></p>
        <button type="submit" class="contact-submit">Submit</button>
    </form>
</section>
<?php require __DIR__ . "/nayem_footer.php"; ?>
