<?php
session_start();
require('conexao.php');
require('config.php');
require('config-usuario.php');

$logado = @$_SESSION["logado"];
verificaMensagem();
paginaRestrita(@$_SESSION['logado'], "login.php", "Você precisa estar logado para acessar essa página.");

$id = $_POST["id"];
$email = $_POST["email"];
$senha = $_POST["senha"];

if (editarUsuario($id, $email, $senha, $conn)) {
    header("Location: listar-usuarios.php?tipo=1&mensagem=Edição realizada com sucesso");
} else {
    header("Location: listar-usuarios.php?tipo=0&mensagem=Erro durante a edição: " . mysqli_error($conn));
}


mysqli_close($conn);
?>