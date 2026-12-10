<?php
session_start();

// Déjà connecté : direct vers le site
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$errors = [];
$email = "";

if (isset($_POST["login"])) {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $errors[] = "Tous les champs doivent être remplis.";
    } else {
        require_once "data_base.php"; // doit définir $conn

        $stmt = mysqli_prepare($conn, "SELECT id, full_name, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true); // sécurité contre le vol de session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["pseudo"]  = $user["full_name"];

            header("Location: index.php");
            exit;
        } else {
            // Message volontairement vague (ne révèle pas si l'email existe)
            $errors[] = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style_register.css">
</head>
<body>
    <div class="container">
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>

        <form action="" method="post">
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email"
                       value="<?= htmlspecialchars($email) ?>">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Mot de passe">
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Se connecter" name="login">
            </div>
        </form>
        <div><p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p></div>
    </div>
</body>
</html>
