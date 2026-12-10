<?php
$host     = "localhost";
$user     = "root";
$password = "root";
$database = "ma_base";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connexion impossible : " . mysqli_connect_error());
}
