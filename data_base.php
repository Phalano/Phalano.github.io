<?php
$host     = "localhost";
$user     = "root";
$password = "root";
$database = "login_register";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connexion impossible : " . mysqli_connect_error());
}
