<?php
require_once __DIR__ . "/data_base.php";

// Page ouverte quand le joueur clique sur le lien reçu par mail
$token = $_GET["token"] ?? "";
$confirmed = false;

// Un jeton valide fait exactement 64 caractères hexadécimaux
if (is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token) === 1) {
    // On cherche le compte qui possède ce jeton, s'il n'a pas expiré
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE confirm_token = ? AND confirmed = 0 AND token_expires > NOW()");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($user) {
        // On active le compte et on efface le jeton pour qu'il ne serve qu'une fois
        $update = mysqli_prepare($conn, "UPDATE users SET confirmed = 1, confirm_token = NULL, token_expires = NULL WHERE id = ?");
        mysqli_stmt_bind_param($update, "i", $user["id"]);
        $confirmed = mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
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
    <?php if ($confirmed): ?>
      <div class="alert success">Ton compte est activé, tu peux maintenant te connecter.</div>
      <p><a href="login.php">Se connecter</a></p>
    <?php else: ?>
      <div class="alert error">Ce lien est invalide, déjà utilisé ou expiré.</div>
      <p>Si ton lien a expiré, tu peux <a href="register.php">recréer ton compte</a>.</p>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
