<?php

require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Admin.php";

requireLogin();

header("Content-Type: application/json");

$keyword = trim($_GET["search"] ?? "");

$stats = getDashboardStats();

$admins = searchAdmins($keyword);

$data = [
    "stats" => $stats,
    "admins" => $admins
];

echo json_encode($data);