<?php
require_once __DIR__ . "/auth.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    logout_user();
    http_response_code(204);
    exit;
}

header("Location: login.php");
exit;
