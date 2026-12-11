<?php
require_once "data_base.php";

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
        $stmt = mysqli_prepare($conn, "INSERT INTO users (pseudo, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $pseudo, $email, $password_hash);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $errors[] = "Erreur lors de la création du compte.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création de compte</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style_register.css">
</head>
<body>
    <div class="container">
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                Compte créé avec succès <a href="login.php">Se connecter</a>
            </div>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="pseudo" placeholder="Pseudo (ex: Phileas)"
                       value="<?= htmlspecialchars($pseudo) ?>">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email (ex: p.f@gmail.com)"
                       value="<?= htmlspecialchars($email) ?>">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Mot de passe">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" placeholder="Répéter le mot de passe">
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
        <div><p>Déjà inscrit ? <a href="login.php">Se connecter</a></p></div>
    </div>
</body>
</html>