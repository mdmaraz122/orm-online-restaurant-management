<?php
// Model: categories table-এর সব query শুধু এই ফাইলে থাকবে।
require_once __DIR__ . "/Database.php";

function getCategories()
{
    global $conn;
    $result = $conn->query("SELECT id, name, status FROM categories ORDER BY id DESC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getCategoryById($id)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id, name, status FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// $ignoreId: update করার সময় নিজের নামকে duplicate ধরা হবে না
function categoryNameExists($name, $ignoreId = 0)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ? AND id != ?");
    $stmt->bind_param("si", $name, $ignoreId);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function categoryHasProducts($id)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM products WHERE category_id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function createCategory($name, $status)
{
    global $conn;
    $stmt = $conn->prepare("INSERT INTO categories (name, status) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $status);
    return $stmt->execute();
}

function updateCategory($id, $name, $status)
{
    global $conn;
    $stmt = $conn->prepare("UPDATE categories SET name = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $name, $status, $id);
    return $stmt->execute();
}

function deleteCategory($id)
{
    global $conn;
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
