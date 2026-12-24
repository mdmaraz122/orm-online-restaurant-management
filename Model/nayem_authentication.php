<?php
require_once __DIR__ . "/Database.php";

function authenticateCustomer(string $username, string $password): ?array {
    global $conn;
    $stmt = $conn->prepare("SELECT id, name, username, password_hash, role FROM nayem_people WHERE username = ? LIMIT 1");
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) { $stmt->close(); return null; }
    $result = $stmt->get_result();
    $account = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}
