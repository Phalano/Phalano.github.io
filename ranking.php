<?php
require_once __DIR__ . "/data_base.php";
require_once __DIR__ . "/mail.php";

// Un joueur est considéré comme déconnecté s'il n'a rien sauvegardé depuis ce nombre de minutes.
// Le jeu sauvegarde toutes les 10 secondes, donc 2 minutes laisse de la marge.
const OFFLINE_AFTER_MINUTES = 2;

// Renvoie le nombre d'unités d'un joueur (0 s'il n'a pas encore de sauvegarde)
function get_score($data, $id)
{
    $key = (string) $id;
    if (!isset($data["saves"][$key]["state"]["unites"])) {
        return 0;
    }
    return (float) $data["saves"][$key]["state"]["unites"];
}

// Renvoie la place d'un joueur au classement (1 = premier)
function get_rank($data, $id)
{
    $my_score = get_score($data, $id);
    $rank = 1;
    foreach ($data["saves"] as $key => $save) {
        if ((int) $key !== (int) $id && get_score($data, $key) > $my_score) {
            $rank++;
        }
    }
    return $rank;
}

// Renvoie la liste des joueurs triée du meilleur au moins bon
function get_ranking($data)
{
    $players = [];
    foreach ($data["saves"] as $key => $save) {
        $players[] = [
            "id"     => (int) $key,
            "pseudo" => (string) ($save["pseudo"] ?? "?"),
            "score"  => get_score($data, $key),
        ];
    }
    usort($players, function ($a, $b) {
        return $b["score"] <=> $a["score"];
    });
    return $players;
}

// Appelée après chaque sauvegarde d'un joueur.
// $before = les sauvegardes avant, $after = les sauvegardes après.
// Cherche les joueurs qu'il vient de dépasser et les prévient par mail.
function notify_overtaken_players($before, $after, $player)
{
    $old_score = get_score($before, $player["id"]);
    $new_score = get_score($after, $player["id"]);

    // Si le score n'a pas augmenté, il n'a dépassé personne
    if ($new_score <= $old_score) {
        return;
    }

    foreach ($after["saves"] as $key => $save) {
        $other_id = (int) $key;
        if ($other_id === (int) $player["id"]) {
            continue;
        }
        $other_score = get_score($after, $other_id);

        // L'autre joueur était devant avant cette sauvegarde, et il est derrière maintenant
        if ($other_score > $old_score && $other_score < $new_score) {
            send_overtake_mail($other_id, $player["pseudo"], get_rank($after, $other_id));
        }
    }
}

// Envoie le mail "tu as été dépassé" à un joueur, seulement s'il est déconnecté
// et s'il n'a pas déjà reçu ce mail depuis sa dernière connexion.
function send_overtake_mail($id, $overtaker_pseudo, $new_rank)
{
    global $conn;

    $sql = "SELECT pseudo, email FROM users
            WHERE id = ?
              AND confirmed = 1
              AND ranking_mail_sent = 0
              AND (last_activity IS NULL OR last_activity < DATE_SUB(NOW(), INTERVAL ? MINUTE))";
    $stmt = mysqli_prepare($conn, $sql);
    $minutes = OFFLINE_AFTER_MINUTES;
    mysqli_stmt_bind_param($stmt, "ii", $id, $minutes);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    // Joueur connecté, déjà prévenu, ou compte non confirmé : pas de mail
    if (!$user) {
        return;
    }

    // On note le mail comme envoyé AVANT de l'envoyer.
    // Si deux sauvegardes arrivent en même temps, une seule passera cette étape
    // (la deuxième ne modifiera aucune ligne), donc le joueur ne reçoit qu'un mail.
    $update = mysqli_prepare($conn, "UPDATE users SET ranking_mail_sent = 1 WHERE id = ? AND ranking_mail_sent = 0");
    mysqli_stmt_bind_param($update, "i", $id);
    mysqli_stmt_execute($update);
    $changed = mysqli_stmt_affected_rows($update);
    mysqli_stmt_close($update);

    if ($changed !== 1) {
        return;
    }

    $message = "Bonjour " . $user["pseudo"] . ",\n\n"
        . "Pendant ton absence, " . $overtaker_pseudo . " t'a dépassé au classement de Skill Tree.\n"
        . "Tu es maintenant " . $new_rank . "e.\n\n"
        . "Reviens jouer pour reprendre ta place : " . SITE_URL . "/login.php\n\n"
        . "Tu ne recevras pas d'autre mail de ce type avant ta prochaine connexion.\n"
        . "Ceci est un mail automatique, merci de ne pas y répondre.";

    send_mail($user["email"], "Quelqu'un t'a dépassé au classement !", $message);
}
