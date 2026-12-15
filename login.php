<?php
require_once __DIR__ . "/auth.php";

if (current_user()) {
    header("Location: index.php");
    exit;
}

$errors = [];
$email = "";

if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $errors[] = "Tous les champs doivent être remplis.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, pseudo, password, confirmed FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$user || !password_verify($password, $user["password"])) {
            $errors[] = "Email ou mot de passe incorrect.";
        } elseif ((int) $user["confirmed"] !== 1) {
            // Le mot de passe est bon mais le compte n'est pas encore activé
            $errors[] = "Ton compte n'est pas encore confirmé. Clique sur le lien reçu par mail.";
        } else {
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int) $user["id"];
            $_SESSION["pseudo"] = $user["pseudo"];
            remember_user((int) $user["id"], $user["password"]);
            mark_user_active((int) $user["id"]);
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Connexion</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Figtree:wght@400;600&display=swap">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Skill Tree</h1>
</header>
<main>
  <div class="auth-card">
    <h2>Connexion</h2>
    <?php
    foreach ($errors as $error) {
        echo '<div class="alert error">' . htmlspecialchars($error) . '</div>';
    }
    ?>
    <form action="login.php" method="post">
      <div class="field">
        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
      </div>
      <div class="field">
        <input type="password" name="password" placeholder="Mot de passe">
      </div>
      <button class="primary" type="submit" name="login">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
  </div>
</main>
</body>
</html>
