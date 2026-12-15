<?php
require_once __DIR__ . "/data_base.php";

const REMEMBER_COOKIE = "remember";
const REMEMBER_DAYS = 30;
define("PRIVATE_DIR", __DIR__ . "/private_data");

function private_dir()
{
    $dir = PRIVATE_DIR;
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
        if (!is_dir($dir)) {
            http_response_code(500);
            exit("Dossier privé inaccessible");
        }
    }
    $htaccess = $dir . "/.htaccess";
    if (!is_file($htaccess)) {
        file_put_contents(
            $htaccess,
            "Options -Indexes\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n"
        );
    }
    return $dir;
}

function secret_key()
{
    $file = private_dir() . "/secret.key";
    if (!is_file($file)) {
        file_put_contents($file, bin2hex(random_bytes(32)), LOCK_EX);
    }
    return trim((string) file_get_contents($file));
}

function cookie_options($expires)
{
    return [
        "expires"  => $expires,
        "path"     => "/",
        "secure"   => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax",
    ];
}

function start_session()
{
    if (session_status() === PHP_SESSION_NONE) {
        $options = cookie_options(0);
        $options["lifetime"] = 0;
        unset($options["expires"]);
        session_set_cookie_params($options);
        session_start();
    }
}

function remember_signature($id, $expires, $password_hash)
{
    return hash_hmac("sha256", "$id|$expires|$password_hash", secret_key());
}

function remember_user($id, $password_hash)
{
    $expires = time() + REMEMBER_DAYS * 86400;
    $value = $id . ":" . $expires . ":" . remember_signature($id, $expires, $password_hash);
    setcookie(REMEMBER_COOKIE, $value, cookie_options($expires));
}

function current_user()
{
    global $conn;
    start_session();

    if (isset($_SESSION["user_id"])) {
        return ["id" => (int) $_SESSION["user_id"], "pseudo" => (string) ($_SESSION["pseudo"] ?? "")];
    }

    $parts = explode(":", (string) ($_COOKIE[REMEMBER_COOKIE] ?? ""));
    if (count($parts) !== 3) {
        return null;
    }
    [$id, $expires, $signature] = $parts;
    $id = (int) $id;
    $expires = (int) $expires;
    if ($id < 1 || $expires < time()) {
        return null;
    }

    $stmt = mysqli_prepare($conn, "SELECT pseudo, password FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$row || !hash_equals(remember_signature($id, $expires, $row["password"]), $signature)) {
        return null;
    }

    session_regenerate_id(true);
    $_SESSION["user_id"] = $id;
    $_SESSION["pseudo"] = $row["pseudo"];
    return ["id" => $id, "pseudo" => $row["pseudo"]];
}

function require_login()
{
    $user = current_user();
    if (!$user) {
        header("Location: login.php");
        exit;
    }
    return $user;
}

// Note que le joueur est en ligne maintenant.
// On remet aussi à zéro le mail de classement : s'il repart, il pourra
// de nouveau recevoir (au maximum) un mail.
function mark_user_active($id)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE users SET last_activity = NOW(), ranking_mail_sent = 0 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Note que le joueur vient de se déconnecter
function mark_user_offline($id)
{
    global $conn;
    $stmt = mysqli_prepare($conn, "UPDATE users SET last_activity = NULL WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function logout_user()
{
    $user = current_user();
    if ($user) {
        mark_user_offline($user["id"]);
    }
    start_session();
    $_SESSION = [];
    setcookie(session_name(), "", cookie_options(time() - 3600));
    setcookie(REMEMBER_COOKIE, "", cookie_options(time() - 3600));
    session_destroy();
}

function decode_saves($raw)
{
    if (trim($raw) === "") {
        return ["saves" => []];
    }
    $data = json_decode($raw, true);
    if (!is_array($data) || !isset($data["saves"]) || !is_array($data["saves"])) {
        return null;
    }
    return $data;
}

function read_saves($file)
{
    if (!is_file($file)) {
        return ["saves" => []];
    }
    $handle = @fopen($file, "r");
    if (!$handle) {
        return null;
    }
    flock($handle, LOCK_SH);
    $raw = (string) stream_get_contents($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    return decode_saves($raw);
}
