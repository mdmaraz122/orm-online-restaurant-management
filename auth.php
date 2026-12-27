<?php
$scriptPath = parse_url($_SERVER["SCRIPT_NAME"] ?? "/", PHP_URL_PATH);
$scriptPath = str_replace("\\", "/", is_string($scriptPath) ? $scriptPath : "/");
$projectBasePath = '';
foreach (["/Controller/", "/view/"] as $marker) {
    $position = stripos($scriptPath, $marker);
    if ($position !== false) {
        $projectBasePath = substr($scriptPath, 0, $position);
        break;
    }
}
if ($projectBasePath === '') {
    $directory = str_replace('\\', '/', dirname($scriptPath));
    $projectBasePath = ($directory === "/" || $directory === ".") ? "" : rtrim($directory, "/");
}
$cookiePath = ($projectBasePath === "" ? "" : $projectBasePath) . "/";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name("RestaurantManagementSession");
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => $cookiePath,
        "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"),
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function csrfToken(): string
{
    if (empty($_SESSION["CsrfToken"]) || !is_string($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function checkCsrf(): void
{
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit("Invalid form request. Please go back, reload the form, and try again.");
    }
}

function requireLogin(): void
{
    global $projectBasePath;

    $adminLoggedIn = ($_SESSION["accessControl"] ?? false) === true &&
        !empty($_SESSION["admin_id"]);
    $nayemUserLoggedIn = !empty($_SESSION["accessControl"]) &&
        !empty($_SESSION["LoggedInId"]);

    if (!$adminLoggedIn && !$nayemUserLoggedIn) {
        $scriptName = basename($_SERVER["SCRIPT_NAME"] ?? "");
        $loginPage = strpos($scriptName, "nayem_") === 0 ? "nayem_contact.php" : "login.php";
        header("Location: " . $projectBasePath . "/view/" . $loginPage);
        exit;
    }
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
}

function requireAdmin(): void
{
    requireLogin();

    if (!in_array($_SESSION["admin_role"] ?? null, ["Admin", "Manager"], true)) {
        http_response_code(403);
        exit("Access denied.");
    }
}

function postOnly(): void
{
    if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
        http_response_code(405);
        header("Allow: POST");
        exit("POST required. Please submit the form from its page.");
    }
}

function csrfPostOnly(): void
{
    postOnly();
    checkCsrf();
}
