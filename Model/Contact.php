<?php
// Model/Contact.php — contacts table er shob SQL kaj (prepared statement + global $conn)

require_once __DIR__ . "/Database.php";

function getAllContacts() {
    global $conn;
    $sql = "SELECT id, customer_name, customer_email, subject, message, status, created_at, updated_at
            FROM contacts
            ORDER BY id DESC";
    $result = $conn->query($sql);
    if (!$result) {
        return [];
    }
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $result->free();
    return $rows;
}

function searchContacts($keyword) {
    global $conn;
    if ($keyword === "") {
        return getAllContacts();
    }

    $like = "%" . $keyword . "%";
    $sql = "SELECT id, customer_name, customer_email, subject, message, status, created_at, updated_at
            FROM contacts
            WHERE customer_name LIKE ?
               OR customer_email LIKE ?
               OR subject LIKE ?
               OR message LIKE ?
               OR status LIKE ?
            ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    $stmt->bind_param("sssss", $like, $like, $like, $like, $like);
    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

function findContactById($id) {
    global $conn;
    $sql = "SELECT id, customer_name, customer_email, subject, message, status, created_at, updated_at
            FROM contacts
            WHERE id = ?
            LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $contact = $result->fetch_assoc();
    $stmt->close();
    return $contact ? $contact : null;
}

function updateContactStatus($id, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE contacts SET status = ? WHERE id = ?");
    if (!$stmt) {
        return ["ok" => false, "errno" => $conn->errno];
    }
    $stmt->bind_param("si", $status, $id);
    $ok = $stmt->execute();
    $errno = $stmt->errno;
    $stmt->close();
    return ["ok" => $ok, "errno" => $errno];
}

function deleteContact($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    if (!$stmt) {
        return ["ok" => false, "affected" => 0, "errno" => $conn->errno];
    }
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $affected = $stmt->affected_rows;
    $errno = $stmt->errno;
    $stmt->close();
    return ["ok" => $ok, "affected" => $affected, "errno" => $errno];
}