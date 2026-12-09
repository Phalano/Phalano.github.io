<?php 

$hostName = "localhost";
$dbUser = "root";
$dbPassword = "password";
$dbName = "login_register";
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);
if (!$conn) {
    die("Quelque chose ne fonctionne pas". mysqli_connect_error());
}

?>