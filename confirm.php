<?php
require_once __DIR__ . "/store.php";

$token = $_GET["token"] ?? "";
$message = "";
$confirmed = false;

if (!is_string($token) || preg_match('/^[a-f0-9]{64}$/', $token) !== 1) {
    $message = "Lien de confirmation invalide.";
} else {
    $record = take_pending($token);

    if ($record === null) {
        $message = "Ce lien est invalide ou a expiré. Recommencez l'inscription.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $record["email"]);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        $exists = mysqli_stmt_num_rows($check) > 0;
        mysqli_stmt_close($check);

        if ($exists) {
            $message = "Ce compte est déjà confirmé.";
            $confirmed = true;
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (pseudo, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $record["pseudo"], $record["email"], $record["password_hash"]);
            if (mysqli_stmt_execute($stmt)) {
                $message = "Votre compte est confirmé, bienvenue " . $record["pseudo"] . " !";
                $confirmed = true;
            } else {
                $message = "Erreur lors de la création du compte. Recommencez l'inscription.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Confirmation du compte</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Figtree:wght@400;600&display=swap">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Skill Tree</h1>
</header>
<main>
  <div class="auth-card">
    <h2>Confirmation du compte</h2>
    <?php
    echo '<div class="alert ' . ($confirmed ? 'success' : 'error') . '">' . htmlspecialchars($message) . '</div>';
    if ($confirmed) {
        echo '<p><a href="login.php">Se connecter</a></p>';
    } else {
        echo '<p><a href="register.php">Retour à l\'inscription</a></p>';
    }
    ?>
  </div>
</main>
</body>
</html>
