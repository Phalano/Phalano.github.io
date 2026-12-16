<?php
// ===== Réglages des mails : à adapter =====================================
 
// "log"  : n'envoie rien, écrit les mails dans private_data/mail.log (pour tester)
// "smtp" : envoie vraiment les mails avec le compte ci-dessous
const MAIL_MODE = "smtp";
 
// Compte d'envoi (exemple Gmail : mot de passe d'application, pas le mot de passe habituel)
const SMTP_HOST = "smtp.gmail.com";
const SMTP_PORT = 465;            // 465 avec "ssl", 587 avec "tls"
const MAIL_SECURITY = "ssl";      // "ssl", "tls" ou "none"
const SMTP_USER = "phileas.ferey@gmail.com";
const SMTP_PASSWORD = "ovhdpexwjaweveli";
 
// Expéditeur (avec Gmail : la même adresse que SMTP_USER)
const MAIL_FROM = "phileas.ferey@gmail.com";
const MAIL_FROM_NAME = "Skill Tree";
 
// Adresse du site pour les liens des mails, sans "/" à la fin (vide = détectée automatiquement)
const SITE_URL = "http://localhost/";
 
 
// ===== Fonctions ===========================================================
 
function site_url()
{
    if (SITE_URL !== "") {
        return rtrim(SITE_URL, "/");
    }
    $https = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    if (preg_match('/^[A-Za-z0-9.\-]+(:\d+)?$/', $host) !== 1) {
        $host = "localhost";
    }
    $folder = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
    return ($https ? "https" : "http") . "://" . $host . $folder;
}
 
function mime_word($text)
{
    return "=?UTF-8?B?" . base64_encode(str_replace(["\r", "\n"], " ", $text)) . "?=";
}
 
function build_message($to, $subject, $body)
{
    $domain = substr(strrchr(MAIL_FROM, "@"), 1);
    $headers = [
        "Date: " . date("r"),
        "From: " . mime_word(MAIL_FROM_NAME) . " <" . MAIL_FROM . ">",
        "To: <" . $to . ">",
        "Subject: " . mime_word($subject),
        "Message-ID: <" . bin2hex(random_bytes(8)) . "@" . $domain . ">",
        "MIME-Version: 1.0",
        "Content-Type: text/plain; charset=UTF-8",
        "Content-Transfer-Encoding: base64",
        "Auto-Submitted: auto-generated",
        "X-Auto-Response-Suppress: All",
    ];
    return implode("\r\n", $headers) . "\r\n\r\n" . rtrim(chunk_split(base64_encode($body), 76, "\r\n"));
}
 
function smtp_expect($socket, $code)
{
    $reply = "";
    while (($line = fgets($socket, 515)) !== false) {
        $reply .= $line;
        if (strlen($line) < 4 || $line[3] === " ") {
            break;
        }
    }
    return strncmp($reply, $code, 3) === 0;
}
 
function smtp_command($socket, $command, $code)
{
    fwrite($socket, $command . "\r\n");
    return smtp_expect($socket, $code);
}
 
function smtp_send($to, $message)
{
    $prefix = MAIL_SECURITY === "ssl" ? "ssl://" : "tcp://";
    $socket = @stream_socket_client($prefix . SMTP_HOST . ":" . SMTP_PORT, $errno, $errstr, 15);
    if (!$socket) {
        error_log("SMTP : connexion impossible ($errstr)");
        return false;
    }
    stream_set_timeout($socket, 15);
 
    $ok = smtp_expect($socket, "220") && smtp_command($socket, "EHLO localhost", "250");
 
    if ($ok && MAIL_SECURITY === "tls") {
        $ok = smtp_command($socket, "STARTTLS", "220")
            && stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)
            && smtp_command($socket, "EHLO localhost", "250");
    }
 
    if ($ok && SMTP_USER !== "") {
        $ok = smtp_command($socket, "AUTH LOGIN", "334")
            && smtp_command($socket, base64_encode(SMTP_USER), "334")
            && smtp_command($socket, base64_encode(SMTP_PASSWORD), "235");
    }
 
    $ok = $ok
        && smtp_command($socket, "MAIL FROM:<" . MAIL_FROM . ">", "250")
        && smtp_command($socket, "RCPT TO:<" . $to . ">", "250")
        && smtp_command($socket, "DATA", "354")
        && smtp_command($socket, preg_replace('/^\./m', '..', $message) . "\r\n.", "250");
 
    if (!$ok) {
        error_log("SMTP : échec de l'envoi vers $to");
    }
    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    return $ok;
}
 
function log_mail($to, $subject, $body)
{
    $dir = __DIR__ . "/private_data";
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    if (!is_file($dir . "/.htaccess")) {
        @file_put_contents($dir . "/.htaccess", "Options -Indexes\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
    }
    $text = "===== " . date("c") . " -> " . $to . " =====\nSujet : " . $subject . "\n\n" . $body . "\n\n";
    return @file_put_contents($dir . "/mail.log", $text, FILE_APPEND | LOCK_EX) !== false;
}
 
// Envoie un mail texte. Retourne true si le mail est parti (ou écrit dans le log), false sinon.
function send_mail($to, $subject, $message)
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    if (MAIL_MODE === "smtp") {
        return smtp_send($to, build_message($to, $subject, $message));
    }
    return log_mail($to, $subject, $message);
}
 
