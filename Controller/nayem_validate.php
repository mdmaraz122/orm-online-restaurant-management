<?php
require_once __DIR__ . "/../auth.php";
header("Cache-Control: no-store");
if (isset($_SESSION["LoggedInId"])) {
    header("Location: ../view/nayem_contact_form.php");
    exit;
}
csrfPostOnly();
require_once __DIR__ . "/../Model/nayem_customer.php";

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
$customerUsername = $_POST["CustomerUsername"] ?? "";
if (is_string($customerUsername)) {
    $customerUsername = trim($customerUsername);
} else {
    $customerUsername = "";
}
$customerEmail = $_POST["CustomerEmail"] ?? "";
if (is_string($customerEmail)) {
    $customerEmail = trim($customerEmail);
} else {
    $customerEmail = "";
}
$customerPassword = $_POST["CustomerPassword"] ?? "";
$customerWebsite = $_POST["CustomerWebsite"] ?? "";
if (is_string($customerWebsite)) {
    $customerWebsite = trim($customerWebsite);
} else {
    $customerWebsite = "";
}
$customerComment = $_POST["CustomerComment"] ?? "";
if (is_string($customerComment)) {
    $customerComment = trim($customerComment);
} else {
    $customerComment = "";
}
$customerGender = $_POST["CustomerGender"] ?? "";
if (is_string($customerGender)) {
    $customerGender = trim($customerGender);
} else {
    $customerGender = "";
}
$errors = [];

if (strlen($customerName) > 100 ||
    !preg_match("/^[\\p{L} '-]+$/u", $customerName)) {
    $errors["CustomerName"] = "Enter a valid name (letters, spaces, ' and -).";
}
if (!preg_match("/^[0-9]{8}$/", $customerID)) {
    $errors["CustomerID"] = "Customer ID must contain exactly 8 digits.";
}
if (!preg_match("/^[A-Za-z0-9_]{3,50}$/", $customerUsername)) {
    $errors["CustomerUsername"] = "Use 3–50 letters, numbers or underscores.";
}
if (strlen($customerEmail) > 254 ||
    !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
    $errors["CustomerEmail"] = "Enter a valid email address.";
}
if (!is_string($customerPassword) || strlen($customerPassword) < 6 ||
    strlen($customerPassword) > 72 || strpos($customerPassword, "\0") !== false) {
    $errors["CustomerPassword"] = "Use a password of 6–72 bytes.";
}
if ($customerWebsite !== "" && (strlen($customerWebsite) > 255 ||
    !filter_var($customerWebsite, FILTER_VALIDATE_URL))) {
    $errors["CustomerWebsite"] = "Enter a valid complete URL.";
}
if (strlen($customerComment) > 500) {
    $errors["CustomerComment"] = "Comment is too long.";
}
if (!in_array($customerGender, ["male", "female", "other"], true)) {
    $errors["CustomerGender"] = "Select a gender.";
}
if (!isset($errors["CustomerID"]) && customerIdExists($customerID)) {
    $errors["CustomerID"] = "Customer ID already exists.";
}
if (!isset($errors["CustomerUsername"]) && usernameExists($customerUsername)) {
    $errors["CustomerUsername"] = "Username already exists.";
}

// Optional photo: validate before moving it.
$uploadedName = "";
$photo = $_FILES["CustomerPhoto"] ?? null;
if ($photo !== null && $photo["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($photo["error"] !== UPLOAD_ERR_OK ||
        !is_string($photo["tmp_name"]) || !is_uploaded_file($photo["tmp_name"])) {
        $errors["CustomerPhoto"] = "Upload failed.";
    } elseif ($photo["size"] > 2 * 1024 * 1024) {
        $errors["CustomerPhoto"] = "Maximum size is 2 MB.";
    } else {
        $type = mime_content_type($photo["tmp_name"]);
        if ($type === "image/jpeg") { $extension = ".jpg"; }
        elseif ($type === "image/png") { $extension = ".png"; }
        else { $errors["CustomerPhoto"] = "Only JPG or PNG allowed."; }
        if (empty($errors)) {
            $uploadedName = bin2hex(random_bytes(16)) . $extension;
            $destination = __DIR__ . "/../Uploads/" . $uploadedName;
            if (!move_uploaded_file($photo["tmp_name"], $destination)) {
                $errors["CustomerPhoto"] = "Could not save photo.";
            }
        }
    }
}

if (empty($errors)) {
    $hash = password_hash($customerPassword, PASSWORD_DEFAULT);
    if (registerCustomer($customerName, $customerID, $customerUsername,
        $customerEmail, $hash, $customerWebsite, $customerComment,
        $customerGender, $uploadedName)) {
        $_SESSION["LoginUsername"] = $customerUsername;
        $_SESSION["LoginMessage"] = "Registration successful. Log in with your new username and password.";
        header("Location: ../view/nayem_contact.php");
        exit;
    }
    // Remove only the newly uploaded demo file if INSERT fails.
    if ($uploadedName !== "") { unlink($destination); }
    $errors["Form"] = "Could not save. Check the ID and username.";
}
require __DIR__ . "/../view/nayem_register.php";
