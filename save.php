<?php
ini_set("display_errors", "0");
ob_start();
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/ranking.php";

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

function respond($status, $body)
{
    ob_clean();
    http_response_code($status);
    echo json_encode($body);
    exit;
}

function write_save($file, $key, $entry)
{
    $handle = @fopen($file, "c+");
    if (!$handle) {
        return false;
    }
    flock($handle, LOCK_EX);
    $data = decode_saves((string) stream_get_contents($handle));
    $done = false;
    if ($data !== null) {
        $data["saves"][$key] = $entry;
        ftruncate($handle, 0);
        rewind($handle);
        fwrite($handle, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        fflush($handle);
        $done = true;
    }
    flock($handle, LOCK_UN);
    fclose($handle);
    return $done;
}

function valid_id($value)
{
    return is_string($value) && preg_match('/^[A-Za-z0-9_]{1,30}$/', $value) === 1;
}

function clean_state($input)
{
    if (!is_array($input)) {
        return null;
    }

    $unites = $input["unites"] ?? 0;
    if (!is_numeric($unites) || !is_finite((float) $unites) || $unites < 0) {
        return null;
    }

    $owned = ["root" => true];
    $received = is_array($input["owned"] ?? null) ? $input["owned"] : [];
    foreach ($received as $id => $value) {
        if ($value === true && valid_id((string) $id) && count($owned) < 200) {
            $owned[(string) $id] = true;
        }
    }

    $branch = $input["branch"] ?? null;
    if (!valid_id($branch)) {
        $branch = null;
    }

    return [
        "unites" => $unites + 0,
        "owned"  => $owned,
        "branch" => $branch,
        "saved"  => (int) (microtime(true) * 1000),
    ];
}

$user = current_user();
session_write_close();

if (!$user) {
    respond(401, ["error" => "Non connecté"]);
}

// Le joueur a le jeu ouvert : il est en ligne
mark_user_active($user["id"]);

$file = private_dir() . "/saves.json";
$key = (string) $user["id"];
$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $data = read_saves($file);
    if ($data === null) {
        respond(500, ["error" => "Erreur serveur"]);
    }
    respond(200, [
        "save" => $data["saves"][$key]["state"] ?? null,
        "now"  => (int) (microtime(true) * 1000),
    ]);
}

if ($method === "POST") {
    if (stripos($_SERVER["CONTENT_TYPE"] ?? "", "application/json") !== 0) {
        respond(415, ["error" => "JSON attendu"]);
    }
    $raw = (string) file_get_contents("php://input");
    if (strlen($raw) > 65536) {
        respond(413, ["error" => "Sauvegarde trop grande"]);
    }
    $state = clean_state(json_decode($raw, true));
    if ($state === null) {
        respond(400, ["error" => "Sauvegarde invalide"]);
    }
    // On garde les sauvegardes d'avant pour savoir qui le joueur va dépasser
    $saves_before = read_saves($file);
    if ($saves_before === null) {
        respond(500, ["error" => "Erreur serveur"]);
    }

    $entry = [
        "user_id"    => $user["id"],
        "pseudo"     => $user["pseudo"],
        "updated_at" => date("c"),
        "state"      => $state,
    ];
    if (!write_save($file, $key, $entry)) {
        respond(500, ["error" => "Erreur serveur"]);
    }

    // Prévient par mail les joueurs déconnectés qui viennent d'être dépassés
    $saves_after = $saves_before;
    $saves_after["saves"][$key] = $entry;
    notify_overtaken_players($saves_before, $saves_after, $user);

    respond(200, ["ok" => true, "saved" => $state["saved"]]);
}

respond(405, ["error" => "Méthode non autorisée"]);
