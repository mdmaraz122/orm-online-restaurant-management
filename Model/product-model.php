<?php
// Model: products table-এর সব query শুধু এই ফাইলে থাকবে।
require_once __DIR__ . "/Database.php";

function getProducts()
{
    global $conn;
    $result = $conn->query(
        "SELECT p.id, p.name, p.image, p.price, p.status, c.name AS category_name
         FROM products p
         JOIN categories c ON c.id = p.category_id
         ORDER BY p.id DESC"
    );
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getProductById($id)
{
    global $conn;
    $stmt = $conn->prepare(
        "SELECT p.id, p.category_id, p.name, p.image, p.price, p.status, c.name AS category_name
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Dropdown-এর জন্য active category। $currentId দিলে সেটা inactive হলেও আসবে (update page-এ লাগে)।
function getProductCategories($currentId = 0)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id, name FROM categories WHERE status = 'active' OR id = ? ORDER BY name");
    $stmt->bind_param("i", $currentId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function productHasOrders($id)
{
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM order_items WHERE product_id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function createProduct($categoryId, $name, $image, $price, $status)
{
    global $conn;
    $stmt = $conn->prepare("INSERT INTO products (category_id, name, image, price, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $categoryId, $name, $image, $price, $status);
    return $stmt->execute();
}

function updateProduct($id, $categoryId, $name, $image, $price, $status)
{
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET category_id = ?, name = ?, image = ?, price = ?, status = ? WHERE id = ?");
    $stmt->bind_param("issssi", $categoryId, $name, $image, $price, $status, $id);
    return $stmt->execute();
}

function deleteProduct($id)
{
    global $conn;
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
