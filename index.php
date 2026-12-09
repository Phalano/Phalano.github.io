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
            $pseudo = $_POST["pseudo"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $repeat_password = $_POST["repeat_password"];
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $errors = array();
            if(empty($pseudo) || empty($email) || empty($password) || empty($repeat_password)){
                array_push($errors, "Tout doit etre rempli");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                array_push($errors,"Email invalid");
            }
            if (strlen($password) < 8) {
                array_push($errors,"Mot de passe trop cours");
            }
            if ($password !== $repeat_password) {
                array_push($errors,"Mot de passe different (fait un effor stp");
            }
            if (count($errors) > 0) {
                foreach ($errors as $error) {
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            } else {
                require_once "data_base.php";
                $sql = "INSERT INTO users (full_name, email, password) VALUES ( ?, ?, ? )";
                $stmt =  mysqli_stat_init($conn);
                $preparestmt =  mysqli_stat_perpare($stmt, $sql);
                if ($preparestmt){
                    mysqli_stmt_bind_param($stmt, "sss", $fullname, $email, $passwordHash);
                    mysqli_stat_execute($stmt);
                    echo "<div class='alert alert-success'>You are registered</div>";
                } else {
                    die("Something went wrong");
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
    </div>
</body>
