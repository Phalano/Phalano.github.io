<?php
require_once __DIR__ . "/data_base.php";
require_once __DIR__ . "/mail.php";

$errors = [];
$success = false;
$pseudo = "";
$email = "";

if (isset($_POST["submit"])) {
    $pseudo = trim($_POST["pseudo"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $repeat_password = $_POST["repeat_password"] ?? "";

    if (empty($pseudo) || empty($email) || empty($password) || empty($repeat_password)) {
        $errors[] = "Tous les champs doivent être remplis.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    if ($password !== $repeat_password) {
        $errors[] = "Les mots de passe sont différents.";
    }

    if (empty($errors)) {
        // On supprime les comptes jamais confirmés dont le lien a expiré,
        // pour que l'adresse mail puisse être réutilisée
        $clean = mysqli_prepare($conn, "DELETE FROM users WHERE email = ? AND confirmed = 0 AND token_expires < NOW()");
        mysqli_stmt_bind_param($clean, "s", $email);
        mysqli_stmt_execute($clean);
        mysqli_stmt_close($clean);

        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        if (mysqli_stmt_num_rows($check) > 0) {
            $errors[] = "Cet email est déjà utilisé.";
        }
        mysqli_stmt_close($check);
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        // Jeton aléatoire envoyé par mail pour confirmer le compte (valable 24h)
        $token = bin2hex(random_bytes(32));

        $stmt = mysqli_prepare($conn, "INSERT INTO users (pseudo, email, password, confirmed, confirm_token, token_expires) VALUES (?, ?, ?, 0, ?, DATE_ADD(NOW(), INTERVAL 1 DAY))");
        mysqli_stmt_bind_param($stmt, "ssss", $pseudo, $email, $password_hash, $token);
        $created = mysqli_stmt_execute($stmt);
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        if (!$created) {
            $errors[] = "Erreur lors de la création du compte.";
        } else {
            $link = SITE_URL . "/confirm.php?token=" . $token;
            $message = "Bonjour " . $pseudo . ",\n\n"
                . "Pour activer ton compte Skill Tree, clique sur ce lien :\n"
                . $link . "\n\n"
                . "Ce lien est valable 24 heures.\n"
                . "Si tu n'as pas créé de compte, ignore simplement ce mail.\n\n"
                . "Ceci est un mail automatique, merci de ne pas y répondre.";

            if (send_mail($email, "Confirme ton compte Skill Tree", $message)) {
                $success = true;
            } else {
                // Sans mail, le compte ne pourra jamais être confirmé : on l'annule
                $delete = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
                mysqli_stmt_bind_param($delete, "i", $new_id);
                mysqli_stmt_execute($delete);
                mysqli_stmt_close($delete);
                $errors[] = "Impossible d'envoyer le mail de confirmation. Réessaie plus tard.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Création de compte</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Figtree:wght@400;600&display=swap">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Skill Tree</h1>
</header>
<main>
  <div class="auth-card">
    <h2>Création de compte</h2>
    <?php
    foreach ($errors as $error) {
        echo '<div class="alert error">' . htmlspecialchars($error) . '</div>';
    }
    if ($success) {
        echo '<div class="alert success">Compte créé ! Un mail de confirmation a été envoyé à ' . htmlspecialchars($email) . '. Clique sur le lien qu\'il contient pour activer ton compte.</div>';
    }
    ?>
    <form action="register.php" method="post">
      <div class="field">
        <input type="text" name="pseudo" placeholder="Pseudo (ex: Phileas)" value="<?= htmlspecialchars($pseudo) ?>">
      </div>
      <div class="field">
        <input type="email" name="email" placeholder="Email (ex: p.f@gmail.com)" value="<?= htmlspecialchars($email) ?>">
      </div>
      <div class="field">
        <input type="password" name="password" placeholder="Mot de passe">
      </div>
      <div class="field">
        <input type="password" name="repeat_password" placeholder="Répéter le mot de passe">
      </div>
      <button class="primary" type="submit" name="submit">Créer mon compte</button>
    </form>
    <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
  </div>
</main>
</body>
</html>
