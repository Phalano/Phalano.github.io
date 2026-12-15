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

---

## Organisation du projet

```text
├── README.md         # Documentation du projet
├── private_data/     # Fichiers de sauvegarde et clés de cryptage
│   ├── .htaccess     # Empeche l'accès de save.json aux utilisateurs
│   ├── login_register.sql # Contient la database du projet 
│   ├── save.json     # Contient la sauvegarde de chaque compte
│   └── secret.key    # Clé de cryptage
├── auth.php          # Authentification pour se connecter
├── data_base.php     # Recupère la database
├── index.php         # Page de base du jeu
├── login.php         # Page de connexion
├── logout.php        # Page de deconnexion
├── register.php      # Page de création de compte
├── save.php          # Sauvegarde l'état de la partie dans save.json
├── script2.js        # Script contenant le moteur du jeu
├── skill2.js         # Script contenant l'arbre de talent du jeu
└── style.css         # Contient le style de toutes les pages
```

---
## Ce qu'il y a à rajouter
  - Plus de diversité dans les skills
  - Plus de choses à la fin
  - Plus de méchanique unique (ex: mini jeu de peche pour améliorer les gains)
