<?php
require_once __DIR__ . "/Database.php";

function registerCustomer($name, $customerID, $username, $email, $hash, $website, $comment, $gender, $photo) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO nayem_people (name, id_number, username, email, password_hash, website, comment, gender, photo, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'customer')");
    if (!$stmt) { return false; }
    $stmt->bind_param("sssssssss", $name, $customerID, $username, $email, $hash, $website, $comment, $gender, $photo);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function customerIdExists($customerID) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM nayem_people WHERE id_number = ? LIMIT 1");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $customerID);
    return matchingRecordExists($stmt);
}

function usernameExists($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM nayem_people WHERE username = ? LIMIT 1");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("s", $username);
    return matchingRecordExists($stmt);
}

function matchingRecordExists($stmt) {
    if (!$stmt->execute()) { $stmt->close(); databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { $stmt->close(); databaseError(); }
    $exists = $result->num_rows > 0;
    $stmt->close();
    return $exists;
}

function databaseError() {
    http_response_code(500);
    exit("Database operation failed. Check the database and table setup.");
}

function getCustomers($search = "") {
    global $conn;
    if ($search === "") {
        $result = $conn->query("SELECT id, name, id_number, username, email FROM nayem_people WHERE role = 'customer' ORDER BY id");
        if (!$result) { databaseError(); }
        return $result;
    }
    $pattern = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT id, name, id_number, username, email FROM nayem_people WHERE role = 'customer' AND (name LIKE ? OR id_number LIKE ?) ORDER BY id");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("ss", $pattern, $pattern);
    if (!$stmt->execute()) { $stmt->close(); databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { $stmt->close(); databaseError(); }
    // get_result() is buffered, so it remains readable after closing the statement.
    $stmt->close();
    return $result;
}

function getCustomer($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, name, id_number, username, email, website, comment, gender, photo FROM nayem_people WHERE id = ? AND role = 'customer' LIMIT 1");
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { $stmt->close(); databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { $stmt->close(); databaseError(); }
    $customer = $result->fetch_assoc();
    $stmt->close();
    return $customer;
}

function updateCustomer($id, $name, $customerID) {
    global $conn;
    $stmt = $conn->prepare("UPDATE nayem_people SET name = ?, id_number = ? WHERE id = ? AND role = 'customer'");
    if (!$stmt) { return false; }
    $stmt->bind_param("ssi", $name, $customerID, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function deleteCustomer($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM nayem_people WHERE id = ? AND role = 'customer'");
    if (!$stmt) { return false; }
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
