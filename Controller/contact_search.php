<?php
// Controller/contact_search.php — AJAX live search for contacts (JSON response)

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../auth.php";

if (!isset($_SESSION["accessControl"]) || $_SESSION["accessControl"] !== true) {
    http_response_code(401);
    echo json_encode([
        "ok"       => false,
        "contacts" => [],
        "message"  => "Unauthorized. Please log in first."
    ]);
    exit;
}

require_once __DIR__ . "/../Model/Contact.php";

$q = trim((string) ($_GET["q"] ?? ""));
$contacts = searchContacts($q);

echo json_encode([
    "ok"       => true,
    "count"    => count($contacts),
    "contacts" => $contacts
]);