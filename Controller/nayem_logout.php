<?php
require_once __DIR__ . "/../auth.php";
csrfPostOnly();
session_unset();
$_SESSION["accessControl"] = false;
setcookie(session_name(), "", time() - 3600, $cookiePath);
session_destroy();
header("Location: ../view/nayem_contact.php");
exit;
