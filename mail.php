<?php
// Réglages des mails : à adapter selon ton serveur
// Adresse du site, utilisée pour les liens dans les mails (sans "/" à la fin)
const SITE_URL = "http://localhost/Phalano.github.io";
// Adresse qui apparaît comme expéditeur des mails
const MAIL_FROM = "no-reply@skilltree.local";

// Envoie un mail texte simple avec la fonction mail() de PHP.
// Retourne true si le mail a été confié au serveur mail, false sinon.
function send_mail($to, $subject, $message)
{
    // On vérifie l'adresse pour éviter qu'on glisse des en-têtes dans le mail
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $headers = "From: Skill Tree <" . MAIL_FROM . ">\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    $headers .= "Content-Transfer-Encoding: 8bit\r\n";

    // Le sujet est encodé pour que les accents passent bien
    $subject = "=?UTF-8?B?" . base64_encode($subject) . "?=";

    return mail($to, $subject, $message, $headers);
}
