# Phalano.github.io

  Projet d'idle / clicker game avec un arbre de compétences

## Ce qui a été ajouté:
  -Le systeme de sauvegarde de la session
  -L'arbre de compétences :
  -  - Les regles de bases
  -  - Le système de casino
  -  - L'affichage
  -  - Les statistiques
  -  - Le système d'achat
  -  - Le système de compétences
  -  - Le casino :
  -  -  - La roulette 
  -  -  - Le pile ou face
  -  - Le boost :
  -  -  - L'apparition et disparition
  -  -  - L'effet
  -  - La génération passive :
  -  -  - En ligne et hors ligne
  - Mise en place de la page de connexion
  - Mise en place de la création de compte
  - Mise en place du leaderboard
  - Utilisation de cookies pour garder la connexion
  - Cryptage du fichier de sauvegarde  
  - Confirmation du compte par mail (lien valable 24h, le compte ne peut pas se connecter avant)
  - Mail automatique quand un autre joueur te dépasse au classement pendant que tu es déconnecté
  -  - 1 seul mail au maximum entre deux connexions
  -  - On est considéré déconnecté après avoir cliqué sur Déconnexion, ou après 2 minutes sans sauvegarde

---

## Organisation du projet

```text
├── README.md         # Documentation du projet
├── private_data/     # Fichiers de sauvegarde et clés de cryptage
│   ├── .htaccess     # Empeche l'accès de save.json aux utilisateurs
│   ├── login_register.sql # Contient la database du projet 
│   ├── update_mails.sql   # Ajoute les colonnes pour les mails à une base existante
│   ├── save.json     # Contient la sauvegarde de chaque compte
│   └── secret.key    # Clé de cryptage
├── auth.php          # Authentification pour se connecter
├── classement.php    # Page du classement des joueurs
├── confirm.php       # Page ouverte par le lien de confirmation du mail
├── data_base.php     # Recupère la database
├── index.php         # Page de base du jeu
├── login.php         # Page de connexion
├── logout.php        # Page de deconnexion
├── mail.php          # Réglages des mails + fonction d'envoi (mail() de PHP)
├── ranking.php       # Calcul du classement + mail quand on se fait dépasser
├── register.php      # Page de création de compte
├── save.php          # Sauvegarde l'état de la partie dans save.json
├── script2.js        # Script contenant le moteur du jeu
├── skill2.js         # Script contenant l'arbre de talent du jeu
└── style.css         # Contient le style de toutes les pages
```

---

## Mise en place des mails
  1. Dans phpMyAdmin, exécuter `private_data/update_mails.sql` sur la base `login_register` (une seule fois)
  2. Dans `mail.php`, mettre la bonne adresse du site dans `SITE_URL` (elle sert pour les liens des mails)
  3. Le serveur doit pouvoir envoyer des mails avec la fonction `mail()` de PHP (réglages `SMTP` / `sendmail_path` du php.ini)

---
## Ce qu'il y a à rajouter
  - Plus de diversité dans les skills
  - Plus de choses à la fin
  - Plus de méchanique unique (ex: mini jeu de peche pour améliorer les gains)
