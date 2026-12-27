<?php
// Product-এর ছবি যাচাই, save ও delete

function productImageFolder()
{
    return __DIR__ . "/../Uploads/";
}

function productImageSelected()
{
    $file = $_FILES["image"] ?? null;
    return $file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE;
}

// ভুল থাকলে message, ঠিক থাকলে খালি string
function validateProductImage()
{
    $file = $_FILES["image"];

    if (is_array($file["error"])) {
        return "Upload only one image.";
    }
    if ($file["error"] === UPLOAD_ERR_INI_SIZE || $file["size"] > 2 * 1024 * 1024) {
        return "Image must be 2 MB or smaller.";
    }
    if ($file["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($file["tmp_name"])) {
        return "Image upload failed. Try again.";
    }
    if (productImageExtension($file["tmp_name"]) === "") {
        return "Only JPG or PNG images are allowed.";
    }
    return "";
}

// ফাইলের নাম নয়, ভিতরের আসল data দেখে type ঠিক করে
function productImageExtension($path)
{
    $info = @getimagesize($path);
    $types = ["image/jpeg" => ".jpg", "image/png" => ".png"];
    return $info ? ($types[$info["mime"]] ?? "") : "";
}

// এলোমেলো নামে Uploads folder-এ রাখে। সফল হলে নাম, না হলে খালি string
function saveProductImage()
{
    $temp = $_FILES["image"]["tmp_name"];
    $fileName = "product-" . bin2hex(random_bytes(12)) . productImageExtension($temp);
    return move_uploaded_file($temp, productImageFolder() . $fileName) ? $fileName : "";
}

function removeProductImage($fileName)
{
    $path = productImageFolder() . basename($fileName);
    if ($fileName !== "" && is_file($path)) {
        unlink($path);
    }
}
