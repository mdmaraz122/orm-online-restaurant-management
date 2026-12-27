<?php
require_once __DIR__ . "/Database.php";

function saveContact($accountId, $name, $customerId, $email, $phone, $gender, $message, $terms, $website, $photo) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO nayem_contact_messages (account_id, name, customer_id, email, phone, gender, message, terms, website, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) { return false; }
    $stmt->bind_param("issssssiss", $accountId, $name, $customerId, $email, $phone, $gender, $message, $terms, $website, $photo);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
