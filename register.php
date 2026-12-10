<!DOCTYPE html>
<html lang ="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creation de compte</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style_register.css">
</head>
<body>
    <div class="container">
        <?php
        if(isset($_POST["submit"])){
            $pseudo = trim($_POST["pseudo"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $repeat_password = $_POST["repeat_password"] ?? "";
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $errors = [];
            if(empty($pseudo) || empty($email) || empty($password) || empty($repeat_password)){
                $errors[] = "Tout doit etre rempli";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email invalid";
            }
            if (strlen($password) < 8) {
                $errors[] = "Mot de passe trop cours";
            }
            if ($password !== $repeat_password) {
                $errors[] = "Mot de passe different (fait un effor stp)";
            }
            if (count($errors) > 0) {
                foreach ($errors as $error) {
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            } else {
                require_once "data_base.php";
                $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
                mysqli_stmt_bind_param($check, "s", $email);
                mysqli_stmt_execute($check);
                mysqli_stmt_store_result($check);
                if (mysqli_stmt_num_rows($check) > 0){
                    $errors[] = "Cet email est déja utilisé.";    
                }
                mysqli_stmt_close($check);
            }
            if(count($error) > 0){
                $sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
                $stmt = mysqli_stmt_init($conn);
                
                if(mysqli_stmt_prepare($stmt, $sql)){
                    mysqli_stmt_bind_param($stmt, "sss", $email, $password_hash);
                    if(mysqli_stmt_execute($stmt)){
                        echo "<div class='aler alert-success'>Compte créé avec succès <a href='login.php'>Se connecter</a></div>"
                        $pseudo = $email = "";
                    } else{
                        echo "<div class='alert alert-danger'>Erreur creation de compte.</div>";
                    }
                    mysqli_stmt_close($stmt);
                } else{
                    die("Une erreur est survenue");
                }
            }
        }
        ?>
        <form action="index.php" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="pseudo" placeholder="Pseudo: (ex: Phileas)">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email: (ex: p.f@gmail.com)">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Mot de passe">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" name="repeat_password" placeholder="Répéter le mot de passe">
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
        <div><p>Deja inscrit ? <a href="login.php">Se connecter</a></p></div>
    </div>
</body> 
</html>
