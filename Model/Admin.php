<?php

require_once __DIR__ . "/Database.php";


// Check duplicate email
function emailExists($email)
{
    global $conn;

    $sql = "SELECT id FROM users WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;

    $stmt->close();

    return $exists;
}


// CREATE - Register new staff
function registerAdmin($name, $email, $phone, $role, $gender, $passwordHash)
{
    global $conn;

    $gender = strtolower($gender);

    $sql = "INSERT INTO users
            (name, email, phone, role, gender, password)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssss",
        $name,
        $email,
        $phone,
        $role,
        $gender,
        $passwordHash
    );

    $result = $stmt->execute();

    $stmt->close();

    return $result;
}


// Find staff for login
function findAdminByEmail($email)
{
    global $conn;

    $sql = "SELECT * FROM users
            WHERE email = ?
            AND status = 'active'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    $stmt->close();

    return $admin;
}


// Get dashboard card information
function getDashboardStats()
{
    global $conn;

    $sql = "SELECT
            COUNT(*) AS total,
            COUNT(CASE WHEN role = 'Manager' THEN 1 END) AS managers,
            COUNT(CASE WHEN role = 'Cashier' THEN 1 END) AS cashiers,
            COUNT(CASE WHEN role = 'Head Chef' THEN 1 END) AS chefs
            FROM users";

    $result = $conn->query($sql);

    return $result->fetch_assoc();
}


// READ - Display and dynamically search staff
function searchAdmins($keyword)
{
    global $conn;

    $keyword = trim($keyword);

    $keyword = "%" . strtolower($keyword) . "%";

    $sql = "SELECT id, name, email, phone, role
            FROM users
            WHERE id LIKE ?
            OR LOWER(name) LIKE ?
            OR LOWER(email) LIKE ?
            OR phone LIKE ?
            OR LOWER(role) LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $keyword,
        $keyword,
        $keyword,
        $keyword,
        $keyword
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $admins = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $admins;
}


// READ - Get individual staff information
function getStaffById($id)
{
    global $conn;

    $sql = "SELECT id, name, email, phone, role, gender
            FROM users WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $staff = $result->fetch_assoc();

    $stmt->close();

    return $staff;
}


// UPDATE - Modify staff information
function updateStaff($id, $name, $email, $phone, $role, $gender)
{
    global $conn;

    $gender = strtolower($gender);

    $sql = "UPDATE users
            SET name = ?, email = ?, phone = ?,
                role = ?, gender = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssi",
        $name,
        $email,
        $phone,
        $role,
        $gender,
        $id
    );

    $result = $stmt->execute();

    $stmt->close();

    return $result;
}


// DELETE - Remove staff account
function deleteStaff($id)
{
    global $conn;

    $sql = "DELETE FROM users WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->affected_rows > 0;

    $stmt->close();

    return $result;
}