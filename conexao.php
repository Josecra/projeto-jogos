<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_jogos";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn){
    die("Falha na conexão: ". mysqli_connect_error());
}

?>