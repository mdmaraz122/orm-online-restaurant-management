<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
csrfPostOnly();
require_once __DIR__ . "/../Model/nayem_contact.php";

$customerName = $_POST["customerName"] ?? "";
if (is_string($customerName)) {
    $customerName = trim($customerName);
} else {
    $customerName = "";
}
$customerId = $_POST["customerId"] ?? "";
if (is_string($customerId)) {
    $customerId = trim($customerId);
} else {
    $customerId = "";
}
$email = $_POST["email"] ?? "";
if (is_string($email)) {
    $email = trim($email);
} else {
    $email = "";
}
$phone = $_POST["phone"] ?? "";
if (is_string($phone)) {
    $phone = trim($phone);
} else {
    $phone = "";
}
$gender = $_POST["gender"] ?? "";
if (is_string($gender)) {
    $gender = trim($gender);
} else {
    $gender = "";
}
$message = $_POST["message"] ?? "";
if (is_string($message)) {
    $message = trim($message);
} else {
    $message = "";
}
$terms = $_POST["terms"] ?? "";
if (is_string($terms)) {
    $terms = trim($terms);
} else {
    $terms = "";
}
$website = $_POST["website"] ?? "";
if (is_string($website)) {
    $website = trim($website);
} else {
    $website = "";
}
$errors = [];

if (strlen($customerName) > 400 ||
    !preg_match("/^[\\p{L} '-]{3,}$/u", $customerName)) {
    $errors["customerName"] = "Enter at least 3 characters using letters, spaces, apostrophes or hyphens.";
}
if (!preg_match("/^[0-9]{8}$/", $customerId)) {
    $errors["customerId"] = "Customer ID must have exactly 8 digits.";
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
}
if (!preg_match("/^1[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Enter 10 digits after +880 without the first 0.";
}
if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors["gender"] = "Select a gender.";
}
if ($message === "" || strlen($message) > 500) {
    $errors["message"] = "Enter a message of up to 500 bytes.";
}
if ($terms !== "yes") {
    $errors["terms"] = "Please accept the terms.";
}
if ($website !== "" && (strlen($website) > 255 ||
    !filter_var($website, FILTER_VALIDATE_URL))) {
    $errors["website"] = "Enter a valid complete URL.";
}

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
    if (saveContact($_SESSION["LoggedInId"], $customerName, $customerId, $email,
        "+880" . $phone, $gender, $message, 1, $website, $uploadedName)) {
        $photoName = "";
        if ($uploadedName !== "") {
            $photoName = $photo["name"];
        }
        $_SESSION["ContactResult"] = [
            "Customer Name" => $customerName,
            "Customer ID" => $customerId,
            "Email" => $email,
            "Phone" => "+880" . $phone,
            "Gender" => $gender,
            "Website" => $website,
            "Message" => $message,
            "Terms" => "Accepted",
            "Photo" => $photoName
        ];
        header("Location: ../view/nayem_success.php");
        exit;
    }
    if ($uploadedName !== "") { unlink($destination); }
    $errors["Form"] = "Could not save your contact information.";
}
require __DIR__ . "/../view/nayem_contact_form.php";
