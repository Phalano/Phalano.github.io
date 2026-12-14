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

## Organisation du projet
  - script2.js contient la structure du jeu (avec les outils, régles, affichage, etc...)
  - skills2.js contient les compétences dans l'arbre et leurs effets
  - style.css contient le style de la page
  - index.php est la page de base du jeu
  - data_base.php permet d'utiliser la base de donnée
  - login.php sert à se connecter, en utilisant les infos dans save.json
  - auth.php utilise les cookies pour rester connecter, charge la sauvegarde en la decryptant, permet de vider le cookie lors de la deconnexion
  - logout.php permet la déconnexion 
  - save.php écrit et encode la sauvegarde dans le fichier save.json 
  - save.json contient les sauvegardes de chaque joueurs
  - register.php est la page de création du compte et enregistre le nouveau copmte dans la base de données (avec un ID, une adresse mail et un mdp)

## Ce qu'il y a à rajouter
  - Plus de diversité dans les skills
  - Plus de choses à la fin
  - Plus de méchanique unique (ex: mini jeu de peche pour améliorer les gains)
