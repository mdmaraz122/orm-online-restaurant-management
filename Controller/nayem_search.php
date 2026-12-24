
<?php

require_once __DIR__ . "/../auth.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");

// Localhost-only access
$allowedIPs = [
    "127.0.0.1",
    "::1",
    "::ffff:127.0.0.1"
];

if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", $allowedIPs, true)) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied."]);
    exit;
}

require_once __DIR__ . "/../Model/nayem_customer.php";

$search = $_GET["search"] ?? "";
$search = is_string($search) ? trim($search) : "";

$customers = [];

try {

    if ($search !== "") {

        $result = getCustomers($search);

        if ($result === false) {
            throw new Exception("Customer search failed.");
        }

        while ($row = $result->fetch_assoc()) {

            $customers[] = [
                "id" => $row["id"],
                "name" => $row["name"],
                "id_number" => $row["id_number"]
            ];
        }
    }

    echo json_encode($customers);

} catch (Throwable $e) {

    error_log("Customer Search Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to search customers."
    ]);
}
