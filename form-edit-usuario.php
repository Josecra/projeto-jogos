<?php
session_start();
require('conexao.php');
require('config.php');
require('config-usuario.php');

$logado = @$_SESSION["logado"];
paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");

$id = $_GET["id"];
$usuario = buscarUsuario($id, $conn);

echo criaFormularioEdicaoUsuario($usuario["ID"], $usuario["email"], $usuario["senha"]);

mysqli_close($conn);
?>