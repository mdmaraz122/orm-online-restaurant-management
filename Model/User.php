<?php
// Model/User.php — users table er shob SQL kaj (prepared statement + global $conn)

require_once __DIR__ . "/Database.php";

function getAllUsers() {
    global $conn;
    $sql = "SELECT id, name, email, phone, role, gender, status, created_at
            FROM users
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

function searchUsers($keyword) {
    global $conn;
    if ($keyword === "") {
        return getAllUsers();
    }

    $like = "%" . $keyword . "%";
    $sql = "SELECT id, name, email, phone, role, gender, status, created_at
            FROM users
            WHERE name LIKE ?
               OR email LIKE ?
               OR phone LIKE ?
               OR role LIKE ?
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

function findUserById($id) {
    global $conn;
    $sql = "SELECT id, name, email, phone, role, gender, status, created_at
            FROM users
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
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user ? $user : null;
}

function userEmailExists($email, $excludeId = 0) {
    global $conn;
    if ($excludeId > 0) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("si", $email, $excludeId);
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }
    $result = $stmt->get_result();
    $exists = ($result && $result->num_rows > 0);
    $stmt->close();
    return $exists;
}

function createUser($name, $email, $phone, $role, $gender, $passwordHash, $status) {
    global $conn;
    $sql = "INSERT INTO users (name, email, phone, role, gender, password, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return ["ok" => false, "errno" => $conn->errno];
    }
    $stmt->bind_param("sssssss", $name, $email, $phone, $role, $gender, $passwordHash, $status);
    $ok = $stmt->execute();
    $errno = $stmt->errno;
    $newId = $stmt->insert_id;
    $stmt->close();
    return ["ok" => $ok, "id" => $newId, "errno" => $errno];
}

function updateUser($id, $name, $email, $phone, $role, $gender, $status, $passwordHash = "") {
    global $conn;
    if ($passwordHash !== "") {
        $sql = "UPDATE users
                SET name = ?, email = ?, phone = ?, role = ?, gender = ?, status = ?, password = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return ["ok" => false, "errno" => $conn->errno];
        }
        $stmt->bind_param("sssssssi", $name, $email, $phone, $role, $gender, $status, $passwordHash, $id);
    } else {
        $sql = "UPDATE users
                SET name = ?, email = ?, phone = ?, role = ?, gender = ?, status = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return ["ok" => false, "errno" => $conn->errno];
        }
        $stmt->bind_param("ssssssi", $name, $email, $phone, $role, $gender, $status, $id);
    }

    $ok = $stmt->execute();
    $errno = $stmt->errno;
    $stmt->close();
    return ["ok" => $ok, "errno" => $errno];
}

function deleteUser($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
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