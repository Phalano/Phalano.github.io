-- Mise à jour de la table `users` pour :
--   1) la confirmation de compte par mail
--   2) le mail automatique quand on se fait dépasser au classement
-- À exécuter une seule fois dans phpMyAdmin (onglet SQL) sur la base `login_register`.

ALTER TABLE `users`
  ADD `confirmed` tinyint(1) NOT NULL DEFAULT 0,          -- 1 = compte activé par le lien du mail
  ADD `confirm_token` varchar(64) DEFAULT NULL,           -- jeton envoyé dans le lien de confirmation
  ADD `token_expires` datetime DEFAULT NULL,              -- date limite pour cliquer sur le lien
  ADD `last_activity` datetime DEFAULT NULL,              -- dernière sauvegarde (NULL = déconnecté)
  ADD `ranking_mail_sent` tinyint(1) NOT NULL DEFAULT 0,  -- 1 = mail de classement déjà envoyé
  ADD KEY `confirm_token` (`confirm_token`);

-- Les comptes qui existaient déjà restent utilisables
UPDATE `users` SET `confirmed` = 1;
