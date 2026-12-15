<?php
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/ranking.php";

$user = require_login();

$data = read_saves(private_dir() . "/saves.json");
$players = ($data === null) ? [] : get_ranking($data);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Classement</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Figtree:wght@400;600&display=swap">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Classement</h1>
</header>
<main>
  <div class="board-wrap">
    <?php if (empty($players)): ?>
      <p class="board-empty">Personne n'a encore de sauvegarde.</p>
    <?php else: ?>
      <table class="board">
        <tr>
          <th>Place</th>
          <th>Joueur</th>
          <th>Unités</th>
        </tr>
        <?php
        $place = 1;
        foreach ($players as $player) {
            // On met en valeur la ligne du joueur connecté
            $class = ($player["id"] === $user["id"]) ? ' class="me"' : '';
            echo '<tr' . $class . '>';
            echo '<td class="rank">' . $place . '</td>';
            echo '<td>' . htmlspecialchars($player["pseudo"]) . '</td>';
            echo '<td class="units">' . number_format(floor($player["score"]), 0, ",", " ") . '</td>';
            echo '</tr>';
            $place++;
        }
        ?>
      </table>
    <?php endif; ?>
  </div>
  <footer>
    <a class="ghost" href="index.php">Retour au jeu</a>
  </footer>
</main>
</body>
</html>
